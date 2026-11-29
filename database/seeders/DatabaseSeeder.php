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
                'phone' => '(512) 555-0201',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scorchlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'kitchen@scorchlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0201',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scorchlane Kitchen',
            'company_phone' => '(512) 555-0201',
            'company_email' => 'hello@scorchlane.example',
            'whatsapp' => '15125550201',
            'service_area' => 'Austin, Round Rock, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Lane Mild Case (12)', 'sku' => 'HS-MILD-12', 'category' => 'finished', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 100],
            ['name' => 'Lane Wild Case (12)', 'sku' => 'HS-WILD-12', 'category' => 'finished', 'unit_cost' => 16, 'unit_price' => 42, 'stock_qty' => 80],
            ['name' => 'Habanero Mash (gal)', 'sku' => 'RAW-HAB-MASH', 'category' => 'raw', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Apple Cider Vinegar (gal)', 'sku' => 'RAW-ACV', 'category' => 'raw', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Bottle 5oz Empty', 'sku' => 'PKG-BTL-5', 'category' => 'packaging', 'unit_cost' => 0.4, 'unit_price' => 0, 'stock_qty' => 2500],
            ['name' => 'Custom Sauce Development', 'sku' => 'SVC-DEV', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Tasting Flight Kit', 'sku' => 'KIT-FLIGHT', 'category' => 'finished', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'Pop-up Bar Day', 'sku' => 'SVC-POPUP', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 650, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Kai Morales', 'email' => 'kai@eastsidebbq.example', 'phone' => '(512) 555-3301', 'company' => 'Eastside BBQ', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1400 E 4th St'],
            ['name' => 'Jordan Lee', 'email' => 'ops@roundrocktacos.example', 'phone' => '(512) 555-3310', 'company' => 'Round Rock Tacos', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 E Main St'],
            ['name' => 'Samira Patel', 'email' => 'samira@sanmarcosretail.example', 'phone' => '(512) 555-3399', 'company' => 'San Marcos Retail Foods', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '130 N LBJ Dr'],
            ['name' => 'Evan Brooks', 'email' => 'evan@centexbars.example', 'phone' => '(512) 555-3188', 'company' => 'CenTex Bars Collective', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 Congress Ave'],
            ['name' => 'Nora Quinn', 'email' => 'nora@austinmarkets.example', 'phone' => '(512) 555-3177', 'company' => 'Austin Markets Co-op', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2200 S Lamar Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'House sauce — Eastside BBQ', 'service_type' => 'house', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Wholesale mild — Round Rock', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 1728],
            ['customer' => 2, 'title' => 'Private label — San Marcos', 'service_type' => 'private_label', 'status' => 'quoted', 'sq_ft' => 600, 'quoted_amount' => 15600],
            ['customer' => 3, 'title' => 'Custom heat ladder — CenTex', 'service_type' => 'custom', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 2080, 'final_amount' => 2000],
            ['customer' => 4, 'title' => 'Pop-up heat bar — Austin Markets', 'service_type' => 'popup', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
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
                    'notes' => 'Seeded demo job for Scorchlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Cook sheet lock — Eastside'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tasting flight — CenTex Bars'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'tasting',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build a Heat Ladder',
                'excerpt' => 'Targets before claims.',
                'cover' => 'https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scorchlane maps mild-to-wild against pepper lots so labels stay honest.",
            ],
            [
                'title' => 'Reading a Hot Sauce Lot Code',
                'excerpt' => 'Traceability for kitchens.',
                'cover' => 'https://images.unsplash.com/photo-1472476443507-c7a5948772fc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every case carries cook day, pepper lot, and fill date.",
            ],
            [
                'title' => 'Private Labels Without Mystery Heat',
                'excerpt' => 'Cook sheets first.',
                'cover' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Artwork never ships until the Scoville target is locked.",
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
            ['category' => 'issues', 'title' => 'Batch heat spiked above lock', 'body' => "1. Hold filling.
2. Retest heat.
3. Blend down or quarantine.
4. Update the cook job."],
            ['category' => 'issues', 'title' => 'Retailer reports leaking caps', 'body' => "Quarantine the lot, inspect torques, notify accounts, and log CAPA."],
            ['category' => 'guides', 'title' => 'Prep checklist before cook day', 'body' => "1. Confirm pepper mash and vinegar.
2. Sanitize kettles.
3. Verify cook sheet.
4. Reserve bottles."],
            ['category' => 'guides', 'title' => 'From tasting flight to wholesale case', 'body' => "Flight.
Lock.
Cook.
Fill.
Invoice.
Ship."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add restaurant accounts.
2. Create a cook job.
3. Schedule fills and tastings.
4. Track peppers, vinegar, bottles.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cook jobs, inventory, invoices, scheduling.
Staff: kitchen notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Bottle inventory shows zero mid-week', 'body' => "Receive packaging POs, adjust after count, check open fill jobs."],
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
