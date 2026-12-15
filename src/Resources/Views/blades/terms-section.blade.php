@use(Nezasa\Checkout\Enums\Section)
@php($state = $isExpanded ? 'editing' : 'valid')

<x-checkout::editable-box
    title="{{trans('checkout::page.trip_details.important_information')}}"
    :state="$state"
    :showEdit="true"
    :showCheck="$isCompleted"
    class="{{($termsAndConditions->sections->isEmpty() && $insuranceTerms === null && ! $this->requiresEuPrrlGeneralTermsConfirmation()) ? 'hidden' : ''}}"
    onEdit="reopen('{{Section::TermsAndConditions->value}}')"
>

    @foreach($termsAndConditions->sections as $index => $term)

        <div class="space-y-3 mb-10">
            <!-- Title -->
            <h3 class="text-lg font-semibold text-gray-900">{{ $term->header }}</h3>

            <!-- Text -->
            <div class="text-sm leading-relaxed text-sm text-gray-600

        [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700">

                @if(strlen(strip_tags($term->text)) > config()->integer('checkout.term_limit'))
                    {{str(strip_tags($term->text))->limit(config()->integer('checkout.term_limit')) }}

                    <button
                        type="button"
                        wire:click="openTermsModal({{ $index }})"
                        class="text-blue-600 brand-text-600 font-medium hover:underline inline"
                    >
                        {{trans('checkout::page.trip_details.learn_more')}}

                    </button>

                @else
                    {!! $term->text!!}
                @endif

            </div>

            @if($term->checkboxText)
                <!-- Checkbox Block Container -->
                <div class="rounded-md p-6 mt-4 border
                @error('acceptedTerms.' .$term->getKey())
                border-red-500 @else border-gray-300 @enderror">

                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="acceptedTerms.{{ $term->getKey() }}"
                            wire:change="toggleBox('acceptedTerms.{{ $term->getKey() }}', $event.target.checked)"
                            class="h-5 w-5 text-blue-600 brand-text-600 border-gray-300 rounded">

                        <span class="text-sm inline text-sm text-gray-600

        [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700">
                            @if($term->checkboxText)
                                {!! $term->checkboxText !!}
                            @else
                                {{trans('checkout::page.trip_details.agree_to_statement')}}
                            @endif

                        </span>
                    </label>

                    @error('acceptedTerms.' .$term->getKey())
                    <p class="text-red-600 text-sm mt-2">{{trans('checkout::input.validations.agree_to_continue')}}</p>
                    @enderror
                </div>
            @endif
        </div>

    @endforeach





    @if($insuranceTerms !== null)

            <div class="space-y-3 mb-10">
                <!-- Title -->
                <h3 class="text-lg font-semibold text-gray-900">{{ 'Insurance' }}</h3>

                <!-- Text -->
                <div class="text-sm leading-relaxed text-sm text-gray-600

        [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700">

                    {!! $insuranceTerms->text  !!}

                </div>
                @foreach($insuranceTerms->conditions as $condition)
                    <div class="text-sm leading-relaxed text-sm text-gray-600

        [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700">
                        {!! $condition !!}
                    </div>
                @endforeach

                @if($insuranceTerms->checkboxText)
                    <!-- Checkbox Block Container -->
                    <div class="rounded-md p-6 mt-4 border
                @error('acceptedInsurance.' .$insuranceTerms->getKey())
                border-red-500 @else border-gray-300 @enderror">

                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input
                                type="checkbox"
                                wire:model="acceptedInsurance.{{ $insuranceTerms->getKey() }}"

                                class="h-5 w-5 text-blue-600 brand-text-600 border-gray-300 rounded">

                            <span class="text-sm inline text-sm text-gray-600

           [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700">

                                    {!! $insuranceTerms->checkboxText !!}


                        </span>
                        </label>

                        @error('acceptedInsurance.' .$insuranceTerms->getKey())
                        <p class="text-red-600 text-sm mt-2">{{trans('checkout::input.validations.agree_to_continue')}}</p>
                        @enderror
                    </div>
                @endif
            </div>
        @endif

    @if($this->requiresEuPrrlGeneralTermsConfirmation() && $euPrrl !== null)
        <div class="space-y-3 mb-10">
            @if(filled($euPrrl->title))
                <h3 class="text-lg font-semibold text-gray-900">{{ $euPrrl->title }}</h3>
            @endif

            @if(filled($euPrrl->intro))
                <div class="text-sm leading-relaxed text-gray-600
                    [&_a]:text-blue-600 brand-links-600
                    [&_a]:underline
                    [&_a:hover]:text-blue-700 brand-links-hover-700">
                    {!! $euPrrl->intro !!}
                </div>
            @endif

            @if($euPrrl->links->isNotEmpty())
                <div class="space-y-2">
                    @foreach($euPrrl->links as $link)
                        <a
                            href="{{ $link->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="block text-sm text-blue-600 underline hover:text-blue-700 brand-text-600 brand-hover-text-700"
                        >
                            {{ $link->linkText }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="rounded-md p-6 mt-4 border
                @error('acceptedEuPrrlTerms')
                border-red-500 @else border-gray-300 @enderror">

                <label class="flex items-center space-x-3 cursor-pointer">
                    <input
                        type="checkbox"
                        wire:model="acceptedEuPrrlTerms"
                        wire:change="toggleEuPrrlTerms($event.target.checked)"
                        class="h-5 w-5 text-blue-600 brand-text-600 border-gray-300 rounded">

                    <span class="text-sm inline text-gray-600
                        [&_a]:text-blue-600 brand-links-600
                        [&_a]:underline
                        [&_a:hover]:text-blue-700 brand-links-hover-700">
                        @if(filled($euPrrl->checkboxText))
                            {!! $euPrrl->checkboxText !!}
                        @else
                            {{ trans('checkout::page.trip_details.agree_to_statement') }}
                        @endif
                    </span>
                </label>

                @error('acceptedEuPrrlTerms')
                <p class="text-red-600 text-sm mt-2">{{ trans('checkout::input.validations.agree_to_continue') }}</p>
                @enderror
            </div>
        </div>
    @endif







    <div class="space-y-4 mt-8">
        <div class="h-px bg-gray-200 dark:bg-gray-700 -mx-8"></div>

        <div class="flex justify-between items-center">
            <div></div>
            <button type="button"
                    wire:click="next"
                    class="bg-blue-500 hover:bg-blue-600 text-white brand-bg-500 brand-hover-bg-600 brand-text-contrast px-6 py-2 rounded-md">
                {{trans('checkout::page.trip_details.next')}}
            </button>
        </div>
    </div>

    @if($showTermsModal && $modalTermIndex !== null)
        @php($modalTerm = $termsAndConditions->sections[$modalTermIndex] ?? null)

        @if($modalTerm)
            <div
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                role="dialog"
                aria-modal="true"
            >
                {{-- Backdrop --}}
                <div
                    class="fixed inset-0 bg-gray-900/50"
                    wire:click="closeTermsModal"
                ></div>

                {{-- Modal panel --}}
                <div class="relative bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[85vh] overflow-hidden">
                    <!-- Header (no border) -->
                    <div class="flex items-center justify-between px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $modalTerm->header }}
                        </h2>

                        <button
                            type="button"
                            wire:click="closeTermsModal"
                            class="text-gray-400 hover:text-gray-600 text-xl"
                            aria-label="{{ trans('checkout::page.trip_details.close') }}"
                        >
                            &times;
                        </button>
                    </div>

                    <!-- Body (scrollable) -->
                    <div
                        class="
        px-6 pb-6 overflow-y-auto
        text-sm text-gray-700 leading-relaxed space-y-4
        max-h-[70vh]

        [&_a]:text-blue-600 brand-links-600
        [&_a]:underline
        [&_a:hover]:text-blue-700 brand-links-hover-700
    "
                    >
                        {!! $modalTerm->text !!}
                    </div>

                </div>
            </div>
        @endif
    @endif

</x-checkout::editable-box>
