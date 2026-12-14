<?php

declare(strict_types=1);

namespace GracjanKubicki\ArchitectureKit\Tests\Unit\LaravelAi;

use ArrayAccess;
use Composer\InstalledVersions;
use GracjanKubicki\ArchitectureKit\Architecture;
use GracjanKubicki\ArchitectureKit\Composer\ProjectPackageInventory;
use GracjanKubicki\ArchitectureKit\LaravelAi\LaravelAiCompatibility;
use GracjanKubicki\ArchitectureKit\LaravelAi\LaravelAiProfile;
use GracjanKubicki\ArchitectureKit\Resources\ArchitectureResources;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Filesystem\Filesystem;
use Laravel\Ai\Approvals\Decisions;
use Laravel\Ai\Contracts\ConversationStore;
use Laravel\Ai\Exceptions\FailoverableException;
use Laravel\Ai\Exceptions\ProviderConnectionException;
use Laravel\Ai\Exceptions\StreamErrorException;
use Laravel\Ai\Jobs\BroadcastAgent;
use Laravel\Ai\Jobs\InvokeAgent;
use Laravel\Ai\Responses\StructuredAgentResponse;
use PHPUnit\Framework\TestCase;

final class RealLaravelAiContractTest extends TestCase
{
    public function test_installed_real_package_satisfies_the_selected_profile_contract(): void
    {
        $this->requireRealPackage();

        $root = dirname(__DIR__, 3);
        $files = new Filesystem;
        $result = (new LaravelAiCompatibility(
            new ProjectPackageInventory($files, $root),
            $files,
            $root,
        ))->resolve();

        $this->assertTrue($result->supported(), $result->message.' '.$result->remediation);
        $this->assertNotNull($result->profile);
        $this->assertTrue(class_exists(StructuredAgentResponse::class));
        $this->assertTrue(method_exists(StructuredAgentResponse::class, 'toArray'));
        $this->assertTrue(is_subclass_of(StructuredAgentResponse::class, ArrayAccess::class));

        if (in_array($result->profile, [LaravelAiProfile::V09, LaravelAiProfile::V010, LaravelAiProfile::V011], true)) {
            $this->assertSourceContains($root.'/vendor/laravel/ai/src', 'withProviderOptions');
        }

        if (in_array($result->profile, [LaravelAiProfile::V010, LaravelAiProfile::V011], true)) {
            $this->assertTrue(class_exists(Decisions::class));
            $this->assertTrue(method_exists(ConversationStore::class, 'storeApprovalResults'));
        }

        if ($result->profile === LaravelAiProfile::V011) {
            $this->assertTrue(is_subclass_of(ProviderConnectionException::class, FailoverableException::class));
            $this->assertTrue(class_exists(StreamErrorException::class));
            $this->assertTrue(is_subclass_of(InvokeAgent::class, ShouldQueue::class));
            $this->assertTrue(is_subclass_of(BroadcastAgent::class, ShouldQueue::class));
            $this->assertTrue(method_exists(InvokeAgent::class, 'handle'));
            $this->assertFalse(class_exists('Laravel\\Ai\\FakePendingDispatch'));
            $this->assertSourceContains($root.'/vendor/laravel/ai/src', 'InvokeAgent::dispatch');
            $this->assertSourceContains($root.'/vendor/laravel/ai/src', 'BroadcastAgent::dispatch');
        }

        $target = sys_get_temp_dir().'/architecture-kit-real-ai-'.uniqid('', true);
        $files->ensureDirectoryExists($target);

        try {
            $skill = (new ArchitectureResources($root, $target, $files, laravelAi: $result))
                ->skills([Architecture::LaravelAi])['laravel-ai']->contents;

            $this->assertStringContainsString('Profile: `'.$result->profile->key().'`', $skill);
            $this->assertStringContainsString('response->toArray()', $skill);
            $this->assertStringNotContainsString('structuredOutput()', $skill);
        } finally {
            $files->deleteDirectory($target);
        }
    }

    private function requireRealPackage(): void
    {
        if (InstalledVersions::isInstalled('laravel/ai')) {
            return;
        }

        if (getenv('ARCHITECTURE_KIT_LARAVEL_AI_CONTRACT') === '1') {
            $this->fail('The dedicated laravel-ai-contract job must install laravel/ai.');
        }

        $this->markTestSkipped('The real Laravel AI contract runs in the dedicated Laravel AI 0.11.3 CI contract job.');
    }

    private function assertSourceContains(string $path, string $needle): void
    {
        $files = new Filesystem;

        foreach ($files->allFiles($path) as $file) {
            if ($file->getExtension() === 'php' && str_contains($files->get($file->getPathname()), $needle)) {
                $this->addToAssertionCount(1);

                return;
            }
        }

        $this->fail("Real laravel/ai source does not contain {$needle}.");
    }
}
