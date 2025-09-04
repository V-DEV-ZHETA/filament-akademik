<x-filament-panels::page>
    <x-filament-panels::header
        :actions="$this->getCachedHeaderActions()"
        :heading="$this->getHeading()"
        :subheading="$this->getSubheading()"
    />

    @if ($headerWidgets = $this->getVisibleHeaderWidgets())
        <x-filament-widgets::widgets
            :columns="$this->getHeaderWidgetsColumns()"
            :data="$headerWidgets"
            :widgets="$this->getHeaderWidgets()"
        />
    @endif

    @if ($footerWidgets = $this->getVisibleFooterWidgets())
        <x-filament-widgets::widgets
            :columns="$this->getFooterWidgetsColumns()"
            :data="$footerWidgets"
            :widgets="$this->getFooterWidgets()"
        />
    @endif

    @if ($widgets = $this->getVisibleWidgets())
        <x-filament-widgets::widgets
            :columns="$this->getColumns()"
            :data="$widgets"
            :widgets="$this->getWidgets()"
        />
    @endif
</x-filament-panels::page>
