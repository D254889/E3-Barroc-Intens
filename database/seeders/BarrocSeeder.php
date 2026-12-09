<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\BkrCheck;
use App\Models\CoffeeShipment;
use App\Models\CoffeeType;
use App\Models\Contact;
use App\Models\Contract;
use App\Models\CrmNote;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\DeliveryLine;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Inspection;
use App\Models\InspectionChecklistItem;
use App\Models\InspectionResult;
use App\Models\IntakeForm;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Machine;
use App\Models\MachineContract;
use App\Models\MachineModel;
use App\Models\MachineNotification;
use App\Models\MaintenanceSchedule;
use App\Models\MaintenanceSignature;
use App\Models\MaintenanceUsedPart;
use App\Models\Payment;
use App\Models\PaymentReminder;
use App\Models\Product;
use App\Models\PurchaseApproval;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderLine;
use App\Models\Quote;
use App\Models\QuoteLine;
use App\Models\ServiceTicket;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BarrocSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Model::withoutEvents(function () {
                for ($i = 0; $i < 5; $i++) {
                    $departments = Department::factory()->create();
                    $employees = Employee::factory()->create(['department_id' => $departments->getKey()]);
                    $customers = Customer::factory()->create();
                    $addresses = Address::factory()->create(['customer_id' => $customers->getKey()]);
                    $contacts = Contact::factory()->create(['customer_id' => $customers->getKey()]);
                    $crm_notes = CrmNote::factory()->create(['customer_id' => $customers->getKey(), 'employee_id' => $employees->getKey()]);
                    $products = Product::factory()->create(['product_type' => 'machine', 'name' => 'Test koffiemachine']);
                    $machineProduct = $products;
                    $coffeeProduct = Product::factory()->create(['product_type' => 'coffee', 'name' => 'Test koffiebonen', 'sales_price' => '20.00']);
                    $partProduct = Product::factory()->create(['product_type' => 'spare_part', 'name' => 'Test waterfilter']);
                    $machine_models = MachineModel::factory()->create(['product_id' => $machineProduct->getKey()]);
                    $coffee_types = CoffeeType::factory()->create(['product_id' => $coffeeProduct->getKey()]);
                    $spare_parts = SparePart::factory()->create(['product_id' => $partProduct->getKey()]);
                    $warehouses = Warehouse::factory()->create();
                    $inventory = Inventory::factory()->create(['warehouse_id' => $warehouses->getKey(), 'product_id' => $partProduct->getKey()]);
                    $stock_movements = StockMovement::factory()->create(['inventory_id' => $inventory->getKey(), 'employee_id' => $employees->getKey()]);
                    $suppliers = Supplier::factory()->create();
                    $purchase_orders = PurchaseOrder::factory()->create(['supplier_id' => $suppliers->getKey(), 'employee_id' => $employees->getKey()]);
                    $purchase_order_lines = PurchaseOrderLine::factory()->create(['purchase_order_id' => $purchase_orders->getKey(), 'product_id' => $partProduct->getKey()]);
                    $purchase_approvals = PurchaseApproval::factory()->create(['purchase_order_id' => $purchase_orders->getKey(), 'employee_id' => $employees->getKey()]);
                    $intake_forms = IntakeForm::factory()->create(['customer_id' => $customers->getKey(), 'contact_id' => $contacts->getKey(), 'employee_id' => $employees->getKey(), 'preferred_coffee_id' => $coffee_types->getKey()]);
                    $bkr_checks = BkrCheck::factory()->create(['customer_id' => $customers->getKey(), 'employee_id' => $employees->getKey()]);
                    $quotes = Quote::factory()->create(['customer_id' => $customers->getKey(), 'intake_id' => $intake_forms->getKey(), 'employee_id' => $employees->getKey()]);
                    $quote_lines = QuoteLine::factory()->create(['quote_id' => $quotes->getKey(), 'product_id' => $machineProduct->getKey()]);
                    $contracts = Contract::factory()->create(['customer_id' => $customers->getKey(), 'quote_id' => $quotes->getKey(), 'bkr_check_id' => $bkr_checks->getKey(), 'start_date' => today()->subMonths(2)->startOfMonth(), 'end_date' => today()->subMonths(2)->startOfMonth()->addMonths(12)->subDay()]);
                    $invoices = Invoice::factory()->create(['contract_id' => $contracts->getKey(), 'invoice_date' => today()->subDays(40), 'due_date' => today()->subDays(10), 'status' => 'overdue']);
                    $invoice_lines = InvoiceLine::factory()->create(['invoice_id' => $invoices->getKey(), 'product_id' => null]);
                    $payments = Payment::factory()->create(['invoice_id' => $invoices->getKey()]);
                    $payment_reminders = PaymentReminder::factory()->create(['invoice_id' => $invoices->getKey(), 'status' => 'sent', 'sent_date' => now()]);
                    $deliveries = Delivery::factory()->create(['customer_id' => $customers->getKey(), 'delivery_address_id' => $addresses->getKey()]);
                    $delivery_lines = DeliveryLine::factory()->create(['delivery_id' => $deliveries->getKey(), 'product_id' => $machineProduct->getKey()]);
                    $machines = Machine::factory()->create(['machine_model_id' => $machine_models->getKey(), 'customer_id' => $customers->getKey(), 'delivery_id' => $deliveries->getKey()]);
                    $machine_contracts = MachineContract::factory()->create(['machine_id' => $machines->getKey(), 'contract_id' => $contracts->getKey(), 'start_date' => $contracts->start_date, 'end_date' => $contracts->end_date]);
                    $coffee_shipments = CoffeeShipment::factory()->create(['contract_id' => $contracts->getKey(), 'machine_id' => $machines->getKey(), 'coffee_type_id' => $coffee_types->getKey(), 'delivery_id' => null]);
                    $machine_notifications = MachineNotification::factory()->create(['machine_id' => $machines->getKey()]);
                    $maintenance_schedules = MaintenanceSchedule::factory()->create(['machine_id' => $machines->getKey(), 'employee_id' => $employees->getKey(), 'planner_id' => $employees->getKey(), 'scheduled_start' => now()->subDay()->setTime(10,0), 'scheduled_end' => now()->subDay()->setTime(12,0), 'status' => 'completed']);
                    $service_tickets = ServiceTicket::factory()->create(['customer_id' => $customers->getKey(), 'machine_id' => $machines->getKey(), 'schedule_id' => $maintenance_schedules->getKey(), 'reported_by_contact_id' => $contacts->getKey(), 'reported_by_employee_id' => $employees->getKey()]);
                    $inspection_checklist_items = InspectionChecklistItem::factory()->create();
                    $inspections = Inspection::factory()->create(['machine_id' => $machines->getKey(), 'schedule_id' => $maintenance_schedules->getKey(), 'employee_id' => $employees->getKey(), 'inspection_date' => now()->subDay()->setTime(11,0)]);
                    $inspection_results = InspectionResult::factory()->create(['checklist_item_id' => $inspection_checklist_items->getKey(), 'inspection_id' => $inspections->getKey()]);
                    $maintenance_used_parts = MaintenanceUsedPart::factory()->create(['ticket_id' => $service_tickets->getKey(), 'spare_part_id' => $spare_parts->getKey()]);
                    $maintenance_signatures = MaintenanceSignature::factory()->create(['ticket_id' => null, 'inspection_id' => $inspections->getKey()]);
                }
            });
        });
    }
}
