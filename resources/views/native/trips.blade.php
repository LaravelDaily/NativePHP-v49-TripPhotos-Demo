@use('App\Icons\Ios')
@use('App\Icons\Android')

<native:top-bar title="Travel Journal" subtitle="{{ $trips->count() }} trips · {{ $trips->sum(fn ($trip) => $trip->photos->count()) }} photos">
    <native:top-bar-action id="settings" label="Settings" url="/settings"
        :ios-icon="Ios::Gearshape" :android-icon="Android::Settings" />
</native:top-bar>

<native:scroll-view class="w-full h-full bg-theme-background">
    <native:column class="w-full gap-5 p-4">
        @foreach ($trips as $trip)
            <native:column native:key="trip-{{ $trip->id }}" class="w-full rounded-3xl bg-theme-surface"
                @navigate="'/trips/' . $trip->id" a11y-label="{{ $trip->title }}, {{ $trip->photos->count() }} photos">
                <native:image :src="$trip->photos->first()->url()" fit="cover"
                    class="w-full h-52 rounded-t-3xl bg-theme-surface-variant" />

                <native:column class="w-full gap-2 p-4">
                    <native:text font="headline" class="text-2xl text-theme-on-surface">{{ $trip->title }}</native:text>

                    <native:row class="w-full items-center justify-between">
                        <native:row class="items-center gap-1">
                            <native:icon :ios="Ios::Mappin" :android="Android::Place" :size="16" class="text-theme-accent" />
                            <native:text class="text-sm text-theme-on-surface-variant">{{ $trip->region }}</native:text>
                        </native:row>
                        <native:text class="text-sm text-theme-on-surface-variant">{{ $trip->dateRange() }}</native:text>
                    </native:row>
                </native:column>
            </native:column>
        @endforeach
    </native:column>
</native:scroll-view>
