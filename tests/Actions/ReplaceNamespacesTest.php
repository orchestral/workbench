<?php

namespace Orchestra\Workbench\Tests\Actions;

use Illuminate\Filesystem\Filesystem;
use Orchestra\Workbench\Actions\ReplaceNamespaces;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use function Orchestra\Sidekick\Filesystem\join_paths;

class ReplaceNamespacesTest extends TestCase
{
    /** {@inheritDoc} */
    #[\Override]
    protected function setUp(): void
    {
        $this->beforeApplicationDestroyed(function () {
            @unlink(join_paths(__DIR__, 'tmp', 'DatabaseSeeder.php'));
        });

        parent::setUp();
    }

    /**
     * @test
     *
     * @dataProvider userFactoryDataProvider
     */
    #[Test]
    #[DataProvider('userFactoryDataProvider')]
    public function it_can_replace_user_factory_namespace(string $given)
    {
        $filename = join_paths(__DIR__, 'tmp', 'DatabaseSeeder.php');

        file_put_contents($filename, "<?php\n\nuse {$given};\n");

        (new ReplaceNamespaces(new Filesystem))->handle($filename);

        $this->assertSame("<?php\n\nuse Workbench\Database\Factories\UserFactory;\n", file_get_contents($filename));
    }

    /** @test */
    #[Test]
    public function it_does_not_replace_namespaces_already_replaced()
    {
        $filename = join_paths(__DIR__, 'tmp', 'DatabaseSeeder.php');

        $content = <<<'PHP'
<?php

namespace Workbench\Database\Seeders;

use Workbench\App\Models\User;
use Workbench\Database\Factories\UserFactory;

PHP;

        file_put_contents($filename, $content);

        $action = new ReplaceNamespaces(new Filesystem);
        $action->handle($filename);
        $action->handle($filename);

        $this->assertSame($content, file_get_contents($filename));
    }

    public static function userFactoryDataProvider()
    {
        yield ['Workbench\Database\Factories\UserFactory'];
        yield ['{{WorkbenchUserFactory}}'];
        yield ['{{ WorkbenchUserFactory }}'];
        yield ['{{ WorkbenchFactoryNamespace }}\UserFactory'];
        yield ['Database\Factories\UserFactory'];
        yield ['Orchestra\Testbench\Factories\UserFactory'];
    }
}
