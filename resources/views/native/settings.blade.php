@use('App\Icons\Ios')
@use('App\Icons\Android')

<native:top-bar title="Settings" back />

<native:scroll-view class="w-full h-full bg-theme-background">
    <native:column class="w-full gap-3 p-4">
        <native:text class="text-sm font-semibold text-theme-on-surface-variant px-2">APPEARANCE</native:text>

        <native:column class="w-full gap-4 p-4 rounded-3xl bg-theme-surface">
            <native:row class="w-full items-center gap-3">
                <native:column class="items-center justify-center w-12 h-12 rounded-full bg-theme-primary/15">
                    @if ($currentMode === 'dark')
                        <native:icon :ios="Ios::MoonFill" :android="Android::DarkMode" :size="24" class="text-theme-primary" />
                    @else
                        <native:icon :ios="Ios::SunMax" :android="Android::LightMode" :size="24" class="text-theme-primary" />
                    @endif
                </native:column>
                <native:column class="flex-1 gap-1">
                    <native:text font="headline" class="text-xl text-theme-on-surface">Theme</native:text>
                    <native:text class="text-sm text-theme-on-surface-variant">Showing {{ $currentMode }} mode right now</native:text>
                </native:column>
            </native:row>

            <native:radio-group native:model="appearance">
                <native:radio value="light" label="Light" />
                <native:radio value="dark" label="Dark" />
                <native:radio value="system" label="Same as the phone" />
            </native:radio-group>
        </native:column>
    </native:column>
</native:scroll-view>
