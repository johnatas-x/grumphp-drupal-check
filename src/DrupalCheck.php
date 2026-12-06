<?php

declare(strict_types=1);

namespace GrumphpDrupalCheck;

use GrumPHP\Collection\ProcessArgumentsCollection;
use GrumPHP\Runner\TaskResult;
use GrumPHP\Runner\TaskResultInterface;
use GrumPHP\Task\AbstractExternalTask;
use GrumPHP\Task\Config\ConfigOptionsResolver;
use GrumPHP\Task\Context\ContextInterface;
use GrumPHP\Task\Context\GitPreCommitContext;
use GrumPHP\Task\Context\RunContext;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * GrumPHP task checking Drupal code with drupal-check.
 */
final class DrupalCheck extends AbstractExternalTask
{
    /**
     * Extensions of the Drupal PHP files to check.
     */
    private const EXTENSIONS = ['php', 'inc', 'module', 'install', 'profile', 'theme'];

    /**
     * Boolean options, mapped to the drupal-check flags they enable.
     */
    private const FLAGS = [
        'analysis' => '--analysis',
        'deprecations' => '--deprecations',
        'style' => '--style',
        'php8' => '--php8',
    ];

    /**
     * String options, mapped to the drupal-check options they set.
     */
    private const VALUES = [
        'drupal_root' => '--drupal-root=%s',
        'memory_limit' => '--memory-limit=%s',
    ];

    public static function getConfigurableOptions(): ConfigOptionsResolver
    {
        $resolver = new OptionsResolver();

        foreach (array_keys(self::VALUES) as $option) {
            $resolver->setDefault($option, '');
            $resolver->setAllowedTypes($option, ['string', 'null']);
        }
        foreach (array_keys(self::FLAGS) as $option) {
            $resolver->setDefault($option, $option === 'deprecations');
            $resolver->setAllowedTypes($option, 'bool');
        }
        $resolver->setDefault('exclude_dir', []);
        $resolver->setAllowedTypes('exclude_dir', 'string[]');

        return ConfigOptionsResolver::fromOptionsResolver($resolver);
    }

    public function canRunInContext(ContextInterface $context): bool
    {
        return $context instanceof RunContext || $context instanceof GitPreCommitContext;
    }

    public function run(ContextInterface $context): TaskResultInterface
    {
        $files = $context->getFiles()->extensions(self::EXTENSIONS);
        if ($files->isEmpty()) {
            return TaskResult::createSkipped($this, $context);
        }

        $process = $this->processBuilder->buildProcess($this->buildArguments($files->toArray()));
        $process->run();

        return $process->isSuccessful()
            ? TaskResult::createPassed($this, $context)
            : TaskResult::createFailed($this, $context, $this->formatter->format($process));
    }

    /**
     * @param array<\SplFileInfo> $files
     */
    private function buildArguments(array $files): ProcessArgumentsCollection
    {
        $options = $this->getConfig()->getOptions();
        $arguments = $this->processBuilder->createArgumentsForCommand('drupal-check');

        foreach (self::FLAGS as $option => $flag) {
            $arguments->addOptionalArgument($flag, $options[$option]);
        }
        $arguments->add('--no-progress');
        foreach (self::VALUES as $option => $format) {
            $arguments->addOptionalArgument($format, $options[$option]);
        }
        $arguments->addOptionalCommaSeparatedArgument('--exclude-dir=%s', $options['exclude_dir']);
        foreach ($files as $file) {
            $arguments->add($file->getPathname());
        }

        return $arguments;
    }
}
