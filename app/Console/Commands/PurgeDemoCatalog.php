<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Models\Business;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeDemoCatalog extends Command
{
    protected $signature = 'descuentonic:purge-demo {--force : Run without confirmation}';

    protected $description = 'Remove seeded demo businesses, coupons, merchants, and fake promo banners';

    /** @var list<string> */
    private const DEMO_SLUGS = [
        'burger-house',
        'ferreteria-el-volcan',
        'farmacia-salud-total',
        'cafe-barista',
        'salon-divina',
        'pizza-central',
        'minisuper-don-pepe',
        'veterinaria-amigos',
        'cinemark-metrocentro',
        'gymfit-pro',
        'optica-cristal',
        'restaurante-el-viejo',
        'tecnoshop-nic',
        'libreria-ateneo',
        'sushi-nica',
        'farmacia-del-pueblo',
        'ferreteria-construmax',
        'heladeria-la-fria',
        'salon-glamour',
        'pet-shop-nicaragua',
        'centro-deportivo-nic',
        'supermercado-la-union',
        'cafe-habitual',
        'claro-nicaragua',
    ];

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('¿Borrar negocios y cupones de demo?', true)) {
            $this->info('Cancelado.');

            return self::SUCCESS;
        }

        $businesses = Business::query()
            ->where(function ($q) {
                $q->whereIn('slug', self::DEMO_SLUGS)
                    ->orWhere(function ($inner) {
                        foreach (self::DEMO_SLUGS as $slug) {
                            $inner->orWhere('slug', 'like', $slug.'-%');
                        }
                    });
            })
            ->get();

        $deletedBusinesses = 0;
        $deletedUsers = 0;

        DB::transaction(function () use ($businesses, &$deletedBusinesses, &$deletedUsers) {
            foreach ($businesses as $business) {
                $deletedUsers += User::query()
                    ->where('business_id', $business->id)
                    ->where('role', 'merchant')
                    ->delete();

                $business->redemptions()->delete();
                $business->coupons()->delete();
                $business->branches()->delete();
                $business->delete();
                $deletedBusinesses++;
            }

            // Fake promo banners that reference demo offers
            Banner::query()
                ->where(function ($q) {
                    $q->where('title', 'like', '%GymFit%')
                        ->orWhere('title', 'like', '%Restaurantes con hasta 50%');
                })
                ->delete();
        });

        $this->info("Demo eliminado: {$deletedBusinesses} negocios, {$deletedUsers} usuarios comercio.");

        return self::SUCCESS;
    }
}
