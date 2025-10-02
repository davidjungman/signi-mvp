<?php declare(strict_types = 1);

namespace App\Infrastructure\Symfony;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * @return iterable<BundleInterface>
     */
    public function registerBundles(): iterable
    {
        $contents = require __DIR__ . '/../../../config/bundles.php';
        /**
         * @var class-string<BundleInterface> $class
         * @var array<string, bool>           $envs
         */
        foreach ($contents as $class => $envs) {
            if ($envs[$this->getEnvironment()] ?? $envs['all'] ?? false) {
                yield new $class();
            }
        }
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->import('../../../config/{packages}/*.yaml');
        $container->import('../../../config/{packages}/' . $this->getEnvironment() . '/*.yaml');

        $container->import('../../../config/params.yaml');

        $this->loadDomainServices($container);
        $this->loadDoctrineMappings($container);

        $container->import('../../../config/services.yaml');

        if ($this->getEnvironment() === 'test') {
            $container->import('../../../config/packages/test/*.yaml');
            $container->import('../../../config/services_test.yaml');
        }
    }

    /**
     * @param string $namespace App or Packages
     * @param string $packageName Domain name or package name
     */
    protected function loadControllers(
        ContainerConfigurator $container,
        string $namespace,
        string $packageName,
        string $basePath,
    ): void {
        $appPath = "{$basePath}/{$packageName}/App";

        if (is_dir($appPath)) {
            $container->services()->load(
                "{$namespace}\\{$packageName}\\App\\",
                $appPath,
            )->public()->autoconfigure()->autowire();
        }
    }

    protected function loadCommands(
        ContainerConfigurator $container,
        string $namespace,
        string $packageName,
        string $basePath,
    ): void {
        $cliPath = "{$basePath}/{$packageName}/App/Cli";

        if (is_dir($cliPath)) {
            $container->services()->load(
                "{$namespace}\\{$packageName}\\App\\Cli\\",
                $cliPath,
            )->tag('console.command')
                ->autoconfigure()
                ->autowire();
        }
    }

    protected function loadConfig(
        ContainerConfigurator $container,
        string $basePath,
    ): void {
        $configPath = "{$basePath}/config/services.yaml";
        if (! file_exists($configPath)) {
            return;
        }

        $container->import($configPath);
    }

    protected function loadDomain(
        ContainerConfigurator $container,
        string $namespace,
        string $packageName,
        string $basePath,
    ): void {
        $domainPath = "{$basePath}/{$packageName}/Domain";

        if (is_dir($domainPath)) {
            $container->services()->load(
                "{$namespace}\\{$packageName}\\Domain\\",
                $domainPath,
            )->exclude([
                "{$domainPath}/Entity",
                "{$domainPath}/Dto",
                "{$domainPath}/Enum",
                "{$domainPath}/Attribute",
            ])->autoconfigure()->autowire();
        }
    }

    protected function loadDomainServices(ContainerConfigurator $container): void
    {
        $finder = Finder::create()->directories()->in(PROJECT_DIR)->depth(0);

        foreach ($finder as $dir) {
            $domainName = $dir->getFilename();

            $this->loadControllers($container, 'App', $domainName, PROJECT_DIR);
            $this->loadCommands($container, 'App', $domainName, PROJECT_DIR);
            $this->loadDomain($container, 'App', $domainName, PROJECT_DIR);
        }
    }

    protected function loadDoctrineMappings(ContainerConfigurator $container): void
    {
        $finder = Finder::create()->directories()->in(PROJECT_DIR)->depth(0);

        foreach ($finder as $dir) {
            $domainName = $dir->getFilename();
            $entityPath = "{$dir->getPathname()}/Domain/Entity";
            $repositoryPath = "{$dir->getPathname()}/Infrastructure/Repository";
            $fixturePath = "{$dir->getPathname()}/Domain/Fixture";

            // Automatically map entities if the Entity directory exists
            if (is_dir($entityPath)) {
                $container->extension('doctrine', [
                    'orm' => [
                        'mappings' => [
                            $domainName => [
                                'type' => 'attribute', // Using PHP 8 Attributes for Doctrine
                                'dir' => $entityPath,
                                'prefix' => "App\\{$domainName}\\Domain\\Entity",
                                'is_bundle' => false,
                            ],
                        ],
                    ],
                ]);
            }

            // Automatically register repositories as services if the Repository directory exists
            if (is_dir($repositoryPath)) {
                $container->services()->load(
                    "App\\{$domainName}\\Infrastructure\\Repository\\",
                    $repositoryPath,
                )->autowire()
                    ->autoconfigure()
                    ->tag('doctrine.repository_service');
            }

            // automatically register fixtures
            if (is_dir($fixturePath)) {
                $container->services()->load(
                    "App\\{$domainName}\\Domain\\Fixture\\",
                    $fixturePath,
                )->autowire()
                    ->autoconfigure()
                    ->tag('doctrine.fixture.orm');
            }
        }
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $finder = Finder::create();
        /** @phpstan-ignore-next-line */
        $dirs = $finder->directories()->in(PROJECT_DIR)->depth(0);
        foreach ($dirs as $dir) {
            $routes->import(
                resource: "../../../project/{$dir->getFilename()}/App/",
                type: 'attribute',
                ignoreErrors: true,
            );
        }

        $routes->import('../../../config/routes.yaml');
    }
}
