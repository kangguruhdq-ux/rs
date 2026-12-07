<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedicineAndLedgerCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pharmacist;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->pharmacist = User::factory()->create([
            'role' => User::ROLE_PHARMACY,
        ]);
    }

    protected function createMedicine(array $overrides = []): Medicine
    {
        static $counter = 1;
        $counter++;
        return Medicine::create(array_merge([
            'sku' => 'SKU-' . $counter,
            'name' => 'Obat Uji ' . $counter,
            'category' => 'Analgesik',
            'unit' => 'Tablet',
            'price' => 5000,
            'stock' => 50,
            'minimum_stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    public function test_pharmacy_and_admin_can_access_inventory_and_ledger_tabs(): void
    {
        // Pharmacy catalog tab
        $response = $this->actingAs($this->pharmacist)->get(route('staff.pharmacy.inventory', ['tab' => 'catalog']));
        $response->assertStatus(200);
        $response->assertSee('Katalog Stok Obat');

        // Pharmacy ledger tab
        $response = $this->actingAs($this->pharmacist)->get(route('staff.pharmacy.inventory', ['tab' => 'ledger']));
        $response->assertStatus(200);
        $response->assertSee('Buku Besar Mutasi (Ledger)');

        // Admin catalog tab
        $response = $this->actingAs($this->admin)->get(route('admin.medicines.index', ['tab' => 'catalog']));
        $response->assertStatus(200);
        $response->assertSee('Katalog Master Obat');

        // Admin ledger tab
        $response = $this->actingAs($this->admin)->get(route('admin.medicines.index', ['tab' => 'ledger']));
        $response->assertStatus(200);
        $response->assertSee('Buku Besar Mutasi (Ledger)');
    }

    public function test_pharmacist_can_create_new_medicine_with_initial_ledger_movement(): void
    {
        $response = $this->actingAs($this->pharmacist)->post(route('staff.pharmacy.inventory.store'), [
            'sku' => 'AMOX-500',
            'name' => 'Amoxicillin 500mg',
            'category' => 'Antibiotik',
            'unit' => 'Kapsul',
            'price' => 8500,
            'stock' => 100,
            'minimum_stock' => 20,
            'batch_number' => 'BATCH-AMOX-01',
            'description' => 'Antibiotik spektrum luas',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('medicines', [
            'sku' => 'AMOX-500',
            'name' => 'Amoxicillin 500mg',
            'stock' => 100,
        ]);

        $medicine = Medicine::where('sku', 'AMOX-500')->first();
        $this->assertDatabaseHas('medicine_stock_movements', [
            'medicine_id' => $medicine->id,
            'type' => 'RECEIVE',
            'quantity' => 100,
            'after_stock' => 100,
        ]);
    }

    public function test_pharmacist_can_update_medicine_information(): void
    {
        $medicine = $this->createMedicine([
            'sku' => 'PARAC-500',
            'name' => 'Paracetamol 500mg',
            'price' => 5000,
        ]);

        $response = $this->actingAs($this->pharmacist)->put(route('staff.pharmacy.inventory.update', $medicine), [
            'sku' => 'PARAC-500',
            'name' => 'Paracetamol Forte 650mg',
            'category' => 'Analgesik',
            'unit' => 'Tablet',
            'price' => 7500,
            'minimum_stock' => 15,
            'is_active' => true,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('medicines', [
            'id' => $medicine->id,
            'name' => 'Paracetamol Forte 650mg',
            'price' => 7500,
        ]);
    }

    public function test_pharmacist_can_delete_unused_medicine(): void
    {
        $medicine = $this->createMedicine([
            'sku' => 'VITC-500',
            'name' => 'Vitamin C 500mg',
            'stock' => 10,
        ]);

        $response = $this->actingAs($this->pharmacist)->delete(route('staff.pharmacy.inventory.destroy', $medicine));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('medicines', ['id' => $medicine->id]);
    }

    public function test_stock_card_json_endpoint_returns_movement_history(): void
    {
        $medicine = $this->createMedicine(['stock' => 50]);
        MedicineStockMovement::create([
            'medicine_id' => $medicine->id,
            'type' => 'RECEIVE',
            'before_stock' => 0,
            'quantity' => 50,
            'after_stock' => 50,
            'reference_number' => 'PO-12345',
            'notes' => 'Penerimaan batch awal',
            'created_by' => $this->pharmacist->id,
        ]);

        $response = $this->actingAs($this->pharmacist)->get(route('staff.pharmacy.inventory.card', $medicine));
        $response->assertStatus(200);
        $response->assertJsonPath('medicine.id', $medicine->id);
        $response->assertJsonCount(1, 'movements');
    }

    public function test_erroneous_manual_stock_movement_can_be_reverted_and_deleted(): void
    {
        $medicine = $this->createMedicine(['stock' => 60]);

        // An erroneous receive of 20 was made (stok was 40, became 60)
        $movement = MedicineStockMovement::create([
            'medicine_id' => $medicine->id,
            'type' => 'RECEIVE',
            'before_stock' => 40,
            'quantity' => 20,
            'after_stock' => 60,
            'reference_number' => 'ERR-PO',
            'notes' => 'Salah input penerimaan',
            'created_by' => $this->pharmacist->id,
        ]);

        $response = $this->actingAs($this->pharmacist)->delete(route('staff.pharmacy.inventory.ledger.destroy', $movement));
        $response->assertSessionHas('success');

        // Movement should be deleted
        $this->assertDatabaseMissing('medicine_stock_movements', ['id' => $movement->id]);

        // Medicine stock should be reverted back from 60 to 40
        $medicine->refresh();
        $this->assertEquals(40, $medicine->stock);
    }
}
