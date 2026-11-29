<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(502) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@jarflame.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(502) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@jarflame.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(502) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Jarflame Condiments',
            'company_phone' => '(502) 555-0615',
            'company_email' => 'hello@jarflame.example',
            'whatsapp' => '15025550615',
            'service_area' => 'Louisville, Lexington & Kentucky wholesale routes',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hot Sauce Case', 'sku' => 'JF-HOT', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 96, 'stock_qty' => 999],
            ['name' => 'BBQ Glaze Case', 'sku' => 'JF-GLAZE', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 88, 'stock_qty' => 999],
            ['name' => 'Chili Crisp Case', 'sku' => 'JF-CRISP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 84, 'stock_qty' => 999],
            ['name' => 'Private Label Run', 'sku' => 'JF-PRIV', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Pepper Mash Bin', 'sku' => 'SUP-PEP', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Empty Jar Case', 'sku' => 'SUP-JAR', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Tasting Flight Retail', 'sku' => 'RTL-FLIGHT', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 50],
            ['name' => 'Filler Line Day Kit', 'sku' => 'EQ-FILL', 'category' => 'equipment', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Gabe Miller', 'email' => 'gabe@butchertable.example', 'phone' => '(502) 555-4801', 'company' => 'Butcher Table', 'city' => 'Louisville', 'state' => 'KY', 'zip' => '40202', 'address' => '100 W Main St'],
            ['name' => 'Sophia Nguyen', 'email' => 'sophia@lexingtonmarket.example', 'phone' => '(502) 555-4810', 'company' => 'Lexington Market Co.', 'city' => 'Lexington', 'state' => 'KY', 'zip' => '40507', 'address' => '200 W Vine St'],
            ['name' => 'Ian Brooks', 'email' => 'ops@derbydining.example', 'phone' => '(502) 555-4899', 'company' => 'Derby Dining Group', 'city' => 'Louisville', 'state' => 'KY', 'zip' => '40206', 'address' => '700 E Market St'],
            ['name' => 'Maya Torres', 'email' => 'maya.torres@example.com', 'phone' => '(502) 555-4588', 'company' => null, 'city' => 'Louisville', 'state' => 'KY', 'zip' => '40204', 'address' => '1200 Bardstown Rd'],
            ['name' => 'Chris Adler', 'email' => 'chris@bluegrassbbq.example', 'phone' => '(502) 555-4577', 'company' => 'Bluegrass BBQ', 'city' => 'Louisville', 'state' => 'KY', 'zip' => '40208', 'address' => '1600 S 4th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Hot sauce restock — Butcher Table', 'service_type' => 'hot', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 192],
            ['customer' => 1, 'title' => 'Private label — Lexington Market', 'service_type' => 'private', 'status' => 'in_progress', 'sq_ft' => 500, 'quoted_amount' => 3000],
            ['customer' => 2, 'title' => 'Glaze wholesale — Derby Dining', 'service_type' => 'glaze', 'status' => 'quoted', 'sq_ft' => 120, 'quoted_amount' => 528],
            ['customer' => 3, 'title' => 'Chili crisp — Torres retail', 'service_type' => 'crisp', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 84, 'final_amount' => 84],
            ['customer' => 4, 'title' => 'Case pack — Bluegrass BBQ', 'service_type' => 'wholesale', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 288, 'final_amount' => 288],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Jarflame ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Tasting — Lexington Market'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fill line — Derby Dining'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Recipe Locks Beat Mystery Heat',
                'excerpt' => 'Consistent sauce is a process, not a vibe.',
                'cover' => 'https://images.unsplash.com/photo-1596040033229-a0b34aec04e4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Jarflame keeps formula notes on every batch so wholesale reorders match the first jar.",
            ],
            [
                'title' => 'Louisville Humidity and Jar Shelf Life',
                'excerpt' => 'Moisture fights seals.',
                'cover' => 'https://images.unsplash.com/photo-1472476443507-c7a9bc58ca70?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan fill and cap timing around how Kentucky summers actually feel.",
            ],
            [
                'title' => 'Private Label Without Formula Drift',
                'excerpt' => 'Custom runs need paper trails.',
                'cover' => 'https://images.unsplash.com/photo-1620706857370-e1b9770e0759?auto=format&fit=crop&w=1200&q=80',
                'body' => "Label proofs, lot rules, and acid targets live on the production ticket.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Sauce hotter than last case', 'body' => "Peppers vary by harvest. Ask for batch notes or request a mild SKU blend."],
            ['category' => 'issues', 'title' => 'Wholesale labels mismatched', 'body' => "Confirm SKU on the pick ticket before seal. Photo the case on receipt."],
            ['category' => 'guides', 'title' => 'Prep for a private-label run', 'body' => "1. Lock recipe targets.
2. Approve label art.
3. Set lot rules.
4. Confirm case counts."],
            ['category' => 'guides', 'title' => 'From cook to case', 'body' => "Cook.
pH check.
Fill.
Cap.
Lot code.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add wholesale accounts.
2. Create a batch ticket.
3. Schedule tasting or fill windows.
4. Track jars and peppers.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: batches, inventory, invoices, scheduling.
Staff: production notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Jar stock shows zero mid-week', 'body' => "Reconcile open private-label tickets holding empties. Restock sizes. Adjust stock_qty after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
