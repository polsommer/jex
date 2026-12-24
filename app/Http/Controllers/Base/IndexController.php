<?php

namespace Everest\Http\Controllers\Base;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Everest\Models\Billing\Product;
use Everest\Http\Controllers\Controller;
use Illuminate\View\Factory as ViewFactory;
use Everest\Contracts\Repository\ServerRepositoryInterface;

class IndexController extends Controller
{
    /**
     * IndexController constructor.
     */
    public function __construct(
        protected ServerRepositoryInterface $repository,
        protected ViewFactory $view,
    ) {
    }

    /**
     * Returns listing of user's servers.
     */
    public function index(): View
    {
        if (Auth::check()) {
            return view('templates/base.core');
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
                // The public page must remain available during first-time setup.
            }
        }

        return view('marketing.home', [
            'products' => $products,
            'currency' => config('modules.billing.currency.symbol', '$'),
            'billingReady' => $products->isNotEmpty(),
        ]);
    }
}
