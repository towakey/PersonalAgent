<?php

namespace App\Core;

interface PluginInterface {
    /**
     * Get the unique name of the plugin
     */
    public function getName(): string;

    /**
     * Get the display name of the plugin
     */
    public function getDisplayName(): string;

    /**
     * Render the widget for the dashboard
     */
    public function renderWidget(): string;

    /**
     * Get notifications from this service
     */
    public function getNotifications(): array;
}
