<?php

namespace App\Filament\Concerns;

/**
 * Filament StatsOverviewWidget polls every 5s by default (wire:poll).
 * That floods Livewire requests and makes buttons feel laggy.
 */
trait DisablesWidgetPolling
{
    protected function getPollingInterval(): ?string
    {
        return null;
    }
}
