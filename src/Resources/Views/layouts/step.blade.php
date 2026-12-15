<div class="mb-8">
    <div class="relative w-full grid grid-cols-3 gap-0">
        <div class="flex flex-col items-center relative z-10 w-full cursor-pointer">
            <div class="absolute top-3 left-0 w-full h-0.5 bg-blue-500 brand-bg-500"></div>
            <div class="flex items-center justify-center w-6 h-6 rounded-full text-xs relative z-20 bg-blue-500 text-white shadow-[0px_0px_0px_4px] shadow-blue-300 brand-bg-500 brand-text-contrast brand-halo-300">
                <span class="text-[12px]">1</span></div>
            <div class="mt-2 text-[12px] font-bold text-gray-800 dark:text-gray-200">{{ trans('checkout::page.trip_details.trip_details') }}</div>
        </div>
        <div class="flex flex-col items-center relative z-10 w-full cursor-pointer">
            <div class="absolute top-3 left-0 w-full h-0.5 bg-gray-200 dark:bg-gray-700"></div>
            <div class="flex items-center justify-center w-6 h-6 rounded-full text-xs relative z-20 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                <span class="text-[12px]">2</span></div>
            <div class="mt-2 text-[12px] font-medium text-gray-600 dark:text-gray-400">{{ trans('checkout::page.payment.payment') }}</div>
        </div>
        <div class="flex flex-col items-center relative z-10 w-full cursor-pointer">
            <div class="absolute top-3 left-0 w-full h-0.5 bg-gray-200 dark:bg-gray-700"></div>
            <div class="flex items-center justify-center w-6 h-6 rounded-full text-xs relative z-20 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                <span class="text-[12px]">3</span></div>
            <div class="mt-2 text-[12px] font-medium text-gray-600 dark:text-gray-400">
                {{ trans('checkout::page.booking_confirmation.booking_confirmation') }}
            </div>
        </div>
    </div>
</div>
