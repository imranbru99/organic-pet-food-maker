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
                'phone' => '(541) 555-0169',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@verdantbowl.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(541) 555-0169',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'production@verdantbowl.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(541) 555-0169',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Verdant Bowl Co',
            'company_phone' => '(541) 555-0169',
            'company_email' => 'hello@verdantbowl.example',
            'whatsapp' => '15415550169',
            'service_area' => 'Eugene, Springfield, Corvallis, Portland metro wholesale & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Organic Dog Food Case', 'sku' => 'OFD-DOG-CS', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 96, 'stock_qty' => 80],
            ['name' => 'Organic Cat Food Case', 'sku' => 'OFD-CAT-CS', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 88, 'stock_qty' => 70],
            ['name' => 'Limited Ingredient Case', 'sku' => 'OFD-LI-CS', 'category' => 'supplies', 'unit_cost' => 44, 'unit_price' => 102, 'stock_qty' => 50],
            ['name' => 'Wholesale Starter Kit', 'sku' => 'OFD-WH-KIT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Co-Pack Kitchen Day', 'sku' => 'OFD-COP', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Subscription Refill Bag', 'sku' => 'OFD-REF', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 200],
            ['name' => 'Packaging Sleeve Pack', 'sku' => 'SUP-SLV', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 300],
            ['name' => 'Cold Pack Ship Add-On', 'sku' => 'SUP-COLD', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(541) 555-3301', 'company' => null, 'city' => 'Eugene', 'state' => 'OR', 'zip' => '97401', 'address' => '100 E Broadway'],
            ['name' => 'Devon Blake', 'email' => 'devon@willamettenatural.com', 'phone' => '(541) 555-3310', 'company' => 'Willamette Natural', 'city' => 'Springfield', 'state' => 'OR', 'zip' => '97477', 'address' => '300 Main St'],
            ['name' => 'Sasha Ng', 'email' => 'ops@corvallispetco.example', 'phone' => '(541) 555-3399', 'company' => 'Corvallis Pet Co', 'city' => 'Corvallis', 'state' => 'OR', 'zip' => '97330', 'address' => '200 SW 2nd St'],
            ['name' => 'Riley Fox', 'email' => 'riley.fox@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1200 SE Hawthorne Blvd'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@cascadeorganics.org', 'phone' => '(541) 555-3177', 'company' => 'Cascade Organics', 'city' => 'Eugene', 'state' => 'OR', 'zip' => '97405', 'address' => '400 E 13th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Dog food cases — Harper refill', 'service_type' => 'refill', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 84],
            ['customer' => 1, 'title' => 'Wholesale starter — Willamette Natural', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 960],
            ['customer' => 2, 'title' => 'Limited ingredient — Corvallis Pet', 'service_type' => 'limited', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 612],
            ['customer' => 3, 'title' => 'Co-pack day — Cascade Organics', 'service_type' => 'copack', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Cat food wholesale — Fox boutique', 'service_type' => 'cat_food', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 352, 'final_amount' => 340],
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
                    'notes' => 'Seeded demo job for Verdant Bowl ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Wholesale kit — Willamette'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Co-pack walkthrough — Cascade'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'copack',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Lot Codes Matter on Pet Food Shelves',
                'excerpt' => 'Customers ask where ingredients come from — retailers need answers.',
                'cover' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80',
                'body' => "Verdant Bowl prints lot notes so boutique staff are never guessing.",
            ],
            [
                'title' => 'Building a Limited-Ingredient Line',
                'excerpt' => 'Short lists require disciplined sourcing.',
                'cover' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep proteins and produce traceable before a recipe ever ships.",
            ],
            [
                'title' => 'Wholesale Cadence for Oregon Retailers',
                'excerpt' => 'Reorder windows beat emergency pallets.',
                'cover' => 'https://images.unsplash.com/photo-1589924691995-400dc9dac9cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners get suggested reorder timing tied to case velocity.",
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
            ['category' => 'issues', 'title' => 'Retailer out of organic dog food', 'body' => "1. Check open wholesale jobs.
2. Offer limited-ingredient temporary swap.
3. Prioritize next production slot.
4. Update the order record."],
            ['category' => 'issues', 'title' => 'Cold pack melted in transit', 'body' => "Review ship method, add cold-pack SKU, and replace affected units from inventory."],
            ['category' => 'guides', 'title' => 'Onboarding a wholesale partner', 'body' => "1. Share SKU sheets.
2. Confirm storage needs.
3. Ship starter kit.
4. Set reorder reminder."],
            ['category' => 'guides', 'title' => 'From mix day to pallet', 'body' => "Lot created.
Ingredients staged.
Mix.
Pack.
Label.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add retailers/households.
2. Create a lot/order job.
3. Schedule production.
4. Track packaging inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: lots, inventory, invoices, scheduling.
Staff: production-facing updates."],
            ['category' => 'troubleshoot', 'title' => 'Packaging sleeves at zero', 'body' => "Check open co-pack jobs holding sleeves. Reorder packs. Adjust stock after delivery."],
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
