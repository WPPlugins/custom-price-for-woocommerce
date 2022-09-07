<?php

declare (strict_types=1);
namespace CPWFreeVendor\WPDesk\Logger;

use CPWFreeVendor\Monolog\Handler\HandlerInterface;
use CPWFreeVendor\Monolog\Handler\NullHandler;
use CPWFreeVendor\Monolog\Logger;
use CPWFreeVendor\Monolog\Handler\ErrorLogHandler;
use CPWFreeVendor\WPDesk\Logger\WC\WooCommerceHandler;
final class SimpleLoggerFactory implements \CPWFreeVendor\WPDesk\Logger\LoggerFactory
{
    /** @var Settings */
    private $options;
    /** @var string */
    private $channel;
    /** @var Logger */
    private $logger;
    public function __construct(string $channel, \CPWFreeVendor\WPDesk\Logger\Settings $options = null)
    {
        $this->channel = $channel;
        $this->options = $options ?? new \CPWFreeVendor\WPDesk\Logger\Settings();
    }
    public function getLogger($name = null) : \CPWFreeVendor\Monolog\Logger
    {
        if ($this->logger) {
            return $this->logger;
        }
        $logger = new \CPWFreeVendor\Monolog\Logger($this->channel);
        if ($this->options->use_wc_log && \function_exists('wc_get_logger')) {
            $logger->pushHandler(new \CPWFreeVendor\WPDesk\Logger\WC\WooCommerceHandler(\wc_get_logger(), $this->channel));
        }
        // Adding WooCommerce logger may have failed, if so add WP by default.
        if ($this->options->use_wp_log || empty($logger->getHandlers())) {
            $logger->pushHandler($this->get_wp_handler());
        }
        return $this->logger = $logger;
    }
    private function get_wp_handler() : \CPWFreeVendor\Monolog\Handler\HandlerInterface
    {
        if (\defined('CPWFreeVendor\\WP_DEBUG_LOG') && WP_DEBUG_LOG) {
            return new \CPWFreeVendor\Monolog\Handler\ErrorLogHandler(\CPWFreeVendor\Monolog\Handler\ErrorLogHandler::OPERATING_SYSTEM, $this->options->level);
        }
        return new \CPWFreeVendor\Monolog\Handler\NullHandler();
    }
}
