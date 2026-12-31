<x-filament-panels::page>
    <style>
        .fi-main {
            padding: 0.5rem;
        }

        .fi-page-header-main-ctn {
            padding: 0;
            gap: 0;
        }

        .fi-header {
            display: none;
        }
    </style>

    <div wire:ignore>
        <iframe
            src="{{ $this->getEditorUrl() }}"
            title="{{ $this->getTitle() }}"
            allow="clipboard-write"
            style="display: block; width: 100%; height: calc(100dvh - var(--topbar-height, 4rem) - 1rem); border: 0; border-radius: 0.5rem"
        ></iframe>
    </div>
</x-filament-panels::page>