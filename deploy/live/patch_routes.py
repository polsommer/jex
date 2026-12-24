from pathlib import Path

provider = Path('/var/www/jexactyl/app/Providers/RouteServiceProvider.php')
text = provider.read_text()
marker = "Route::middleware('web')->group(function () {\n"
addition = marker + "                Route::get('/', [\\Jexactyl\\Http\\Controllers\\Base\\IndexController::class, 'index'])->name('index');\n\n"
if text.count(marker) != 1:
    raise SystemExit('route provider marker mismatch')
if "Route::get('/', [\\Jexactyl\\Http\\Controllers\\Base\\IndexController::class" not in text:
    provider.write_text(text.replace(marker, addition, 1))

routes = Path('/var/www/jexactyl/routes/base.php')
text = routes.read_text()
line = "Route::get('/', [Base\\IndexController::class, 'index'])->name('index')->fallback();\n"
if text.count(line) != 1:
    raise SystemExit('base route marker mismatch')
routes.write_text(text.replace(line, '', 1))
