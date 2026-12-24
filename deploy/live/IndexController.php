<?php

namespace Jexactyl\Http\Controllers\Base;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\Factory as ViewFactory;
use Illuminate\View\View;
use Jexactyl\Contracts\Repository\ServerRepositoryInterface;
use Jexactyl\Http\Controllers\Controller;
use Jexactyl\Models\Billing\Product;

class IndexController extends Controller
{
    public function __construct(
        protected ServerRepositoryInterface $repository,
        protected ViewFactory $view
    ) {
    }

    public function index(): View
    {
        if (Auth::check()) {
            return $this->view->make('templates/base.core');
        }

        $products = collect();
        if (config('modules.billing.enabled')) {
            try {
                $products = Product::query()
                    ->whereHas('category', fn ($query) => $query->where('visible', true))
                    ->orderBy('price')
                    ->limit(3)
                    ->get();
            } catch (\Throwable) {
                // Keep the public page available during first-time setup.
            }
        }

        return $this->view->make('marketing.home', [
            'products' => $products,
            'currency' => config('modules.billing.currency.symbol', '$'),
            'billingReady' => $products->isNotEmpty(),
        ]);
    }
}
