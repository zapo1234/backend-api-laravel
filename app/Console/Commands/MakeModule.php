<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeModule extends Command
{
    protected $signature = 'make:module {name}';
    protected $description = 'Generate Controller, Service, Repository, Interface, Model, Request & Resource with Provider binding';

    public function handle()
    {
        $name = ucfirst($this->argument('name'));

        $this->line("🔧 Génération du module : $name");

        if ($this->confirm("Créer le model ?", true)) {
            $this->call('make:model', ['name' => $name]);
        }

        if ($this->confirm("Créer le controller ?", true)) {
            $this->call('make:controller', ['name' => "{$name}Controller"]);
        }

        if ($this->confirm("Créer le service ?", true)) {
            $this->createService($name);
        }

        if ($this->confirm("Créer le repository + interface ?", true)) {
            $this->createRepository($name);
        }

        if ($this->confirm("Créer les Form Requests ?", true)) {
            $requestDir = app_path("Http/Requests/{$name}");

            if (!File::exists($requestDir)) {
                File::makeDirectory($requestDir, 0777, true);
            }

            $this->call('make:request', ['name' => "{$name}/Example{$name}Request"]);
        }

        if ($this->confirm("Créer le Resource ?", true)) {
            $this->call('make:resource', ['name' => "{$name}Resource"]);
        }

        // 👉 AJOUT : création automatique de la migration
        if ($this->confirm("Créer la migration ?", true)) {

            $table = Str::snake(Str::plural($name)); // InvoiceModule → invoice_modules
            $migrationName = "create_{$table}_table";

            $this->call('make:migration', [
                'name' => $migrationName,
                '--create' => $table,
            ]);

            $this->info("✓ Migration créée : {$migrationName}");
        }

        $this->info("🎉 Module $name généré avec succès !");
        return 0;
    }

    private function createService($name)
    {
        $path = app_path("Services/{$name}Service.php");

        if (!File::exists(app_path('Services'))) {
            File::makeDirectory(app_path('Services'), 0777, true);
        }

        $content = <<<PHP
    <?php

    namespace App\Services;

    use App\Repositories\\{$name}RepositoryInterface;

    class {$name}Service
    {
        public function __construct(
            private {$name}RepositoryInterface \$repository
        ) {}

        public function create(array \$data)
        {
            return \$this->repository->create(\$data);
        }

        public function update(int \$id, array \$data)
        {
            return \$this->repository->update(\$id, \$data);
        }
    }
    PHP;

        File::put($path, $content);
        $this->info("✓ Service créé : {$name}Service");
    }

    private function createRepository($name)
    {
        $moduleDir = app_path("Repositories/{$name}");

        if (!File::exists($moduleDir)) {
            File::makeDirectory($moduleDir, 0777, true);
        }

        // Interface
        $interfacePath = "$moduleDir/{$name}RepositoryInterface.php";
        $interfaceContent = <<<PHP
    <?php

    namespace App\Repositories\\$name;

    interface {$name}RepositoryInterface
    {
        public function create(array \$data);
        public function update(int \$id, array \$data);
        public function get(int \$id);
        public function delete(int \$id);
    }
    PHP;
        File::put($interfacePath, $interfaceContent);

        // Repository
        $repoPath = "$moduleDir/{$name}Repository.php";
        $repoContent = <<<PHP
    <?php

    namespace App\Repositories\\$name;

    use App\Models\\$name;

    class {$name}Repository implements {$name}RepositoryInterface
    {
        public function create(array \$data)
        {
            return $name::create(\$data);
        }

        public function update(int \$id, array \$data)
        {
            \$item = $name::findOrFail(\$id);
            \$item->update(\$data);
            return \$item;
        }

        public function get(int \$id)
        {
            return $name::findOrFail(\$id);
        }

        public function delete(int \$id)
        {
            \$item = $name::findOrFail(\$id);
            \$item->delete();
            return true;
        }
    }
    PHP;
        File::put($repoPath, $repoContent);

        $this->info("✓ Repository & Interface avec get/delete créés dans $moduleDir");

        // Binding automatique dans AppServiceProvider
        $providerPath = app_path('Providers/AppServiceProvider.php');
        $contents = File::get($providerPath);

        $bindingLine = "        \$this->app->bind(\\App\\Repositories\\$name\\{$name}RepositoryInterface::class, \\App\\Repositories\\$name\\{$name}Repository::class);";

        if (preg_match('/public function register\(\): void\s*\{/', $contents)) {
            $contents = preg_replace('/(public function register\(\): void\s*\{)/', "$1\n$bindingLine", $contents);
            File::put($providerPath, $contents);
            $this->info("✓ Binding ajouté dans AppServiceProvider");
        } else {
            $this->warn("⚠️ La méthode register() n'a pas été trouvée dans AppServiceProvider. Ajoute le binding manuellement.");
        }
    }
}
