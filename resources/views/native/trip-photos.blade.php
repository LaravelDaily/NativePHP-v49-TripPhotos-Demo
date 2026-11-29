@use('App\Icons\Ios')
@use('App\Icons\Android')

<native:top-bar :title="$trip->title" :subtitle="$trip->dateRange()" back />

<native:scroll-view class="w-full h-full bg-theme-background">
    <native:column class="w-full gap-3 p-4">
        <native:row class="items-center gap-1">
            <native:icon :ios="Ios::Mappin" :android="Android::Place" :size="16" class="text-theme-accent" />
            <native:text class="text-sm text-theme-on-surface-variant">{{ $trip->region }} · {{ $photos->count() }} photos</native:text>
        </native:row>

        <native:text class="text-base leading-relaxed text-theme-on-surface pb-2">{{ $trip->summary }}</native:text>

        {{-- chunk() keeps the keys, so $index is the photo's place in the trip and the viewer's page --}}
        @foreach ($photos->chunk(2) as $row)
            <native:row native:key="row-{{ $loop->index }}" class="w-full gap-3">
                @foreach ($row as $index => $photo)
                    <native:image ref="thumb-{{ $photo->id }}" :src="$photo->url()" fit="cover"
                        class="flex-1 aspect-square rounded-2xl bg-theme-surface-variant"
                        @press="openPhoto({{ $index }})" alt="{{ $photo->caption }}" />
                @endforeach
            </native:row>
        @endforeach
    </native:column>
</native:scroll-view>

{{--
    NEW in mobile-ui 0.11: transition="fade" + morph-from / morph-to.
    The tapped thumbnail grows into the viewer, and on close it shrinks back
    into the thumbnail of whichever photo you paged to.
--}}
<native:modal native:key="photo-viewer" :visible="$viewerOpen" @dismiss="closeViewer" :dismissible="false"
    transition="fade"
    :morph-from="'thumb-' . $photos[$viewerIndex]->id"
    :morph-to="'viewed-' . $photos[$viewerIndex]->id">
    @if ($viewerOpen)
        @php($far = \App\NativeComponents\TripPhotos::DismissDistance)
        {{-- The close button and caption fade out as the photo is dragged away, up or down --}}
        @php($fadeUp = $dismissDrag->interpolate([-$far, 0], [0, 1]))
        @php($fadeDown = $dismissDrag->interpolate([0, $far], [1, 0]))

        <native:stack class="w-full h-full bg-black">

            {{-- A drag the zoom area can't use (the photo isn't zoomed) is handed up to here, and closes the viewer --}}
            <native:gesture-area :pan-y="$dismissDrag" :snap-y="[-$far, 0, $far]" @dragEnd="dismissDragged" class="w-full h-full">
                <native:column class="w-full h-full" :translate-y="$dismissDrag">
                    <native:pager horizontal :page="$viewerIndex" on-page-change="pageChanged" class="w-full h-full">
                        @foreach ($photos as $index => $photo)
                            <native:column native:key="page-{{ $photo->id }}" class="w-full h-full">
                                {{-- NEW in 4.9: @doubleTap.zoom: pinch OR double-tap to zoom, with no PHP round-trip --}}
                                <native:gesture-area :zoom="$zooms[$index]" zoom-min="1" zoom-max="4" @doubleTap.zoom="2"
                                    :pan-x="$pansX[$index]" :pan-y="$pansY[$index]" bounded
                                    :content-ratio="$photo->ratio()" class="w-full h-full">
                                    <native:image ref="viewed-{{ $photo->id }}" :src="$photo->url()" fit="contain"
                                        :scale="$zooms[$index]" :translate-x="$pansX[$index]" :translate-y="$pansY[$index]"
                                        class="w-full h-full" alt="{{ $photo->caption }}" />
                                </native:gesture-area>
                            </native:column>
                        @endforeach
                    </native:pager>
                </native:column>
            </native:gesture-area>

            <native:column class="w-full h-full" :opacity="$fadeUp">
                <native:column class="w-full h-full justify-between px-4 pt-2 pb-6 safe-area" :opacity="$fadeDown">
                    <native:pressable @press="closeViewer" a11y-label="Close"
                        class="w-11 h-11 items-center justify-center rounded-full bg-white/20">
                        <native:icon :ios="Ios::Xmark" :android="Android::Close" :size="22" class="text-white" />
                    </native:pressable>

                    <native:column class="w-full gap-1 px-2">
                        <native:text font="headline" class="text-2xl text-white">{{ $photos[$viewerIndex]->caption }}</native:text>
                        <native:text class="text-sm text-white/70">{{ $viewerIndex + 1 }} of {{ $photos->count() }}</native:text>
                    </native:column>
                </native:column>
            </native:column>
        </native:stack>
    @endif
</native:modal>
