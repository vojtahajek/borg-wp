<?php
/**
 * Kalkulačka úspor plastových lahví
 * @package BorgCZ
 */
?>
<div class="calculator flex flex-col md:flex-row" id="calculator-widget">

    <!-- Vstupy -->
    <div class="w-full md:w-1/2 bg-white p-6 sm:p-10 md:p-14">
        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray mb-6 md:mb-10">Vstupy</p>

        <div class="mb-6 md:mb-8">
            <div class="flex justify-between text-sm md:text-base font-light text-bo-black mb-3">
                <span>Počet osob</span>
                <span class="font-medium" id="calc-persons-val">50</span>
            </div>
            <input type="range" id="calc-persons" min="5" max="500" step="5" value="50"
                   class="w-full h-[2px] bg-black/10 appearance-none cursor-pointer
                          [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4
                          [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full
                          [&::-webkit-slider-thumb]:bg-bo-black">
            <div class="flex justify-between text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">
                <span>5</span><span>500</span>
            </div>
        </div>

        <div class="mb-6 md:mb-8">
            <div class="flex justify-between text-sm md:text-base font-light text-bo-black mb-3">
                <span>Lahví na osobu / den</span>
                <span class="font-medium" id="calc-bottles-val">2</span>
            </div>
            <input type="range" id="calc-bottles" min="1" max="5" step="1" value="2"
                   class="w-full h-[2px] bg-black/10 appearance-none cursor-pointer
                          [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4
                          [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full
                          [&::-webkit-slider-thumb]:bg-bo-black">
            <div class="flex justify-between text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">
                <span>1</span><span>5</span>
            </div>
        </div>

        <div>
            <div class="flex justify-between text-sm md:text-base font-light text-bo-black mb-3">
                <span>Období (roky)</span>
                <span class="font-medium" id="calc-years-val">5</span>
            </div>
            <input type="range" id="calc-years" min="1" max="15" step="1" value="5"
                   class="w-full h-[2px] bg-black/10 appearance-none cursor-pointer
                          [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4
                          [&::-webkit-slider-thumb]:h-4 [&::-webkit-slider-thumb]:rounded-full
                          [&::-webkit-slider-thumb]:bg-bo-black">
            <div class="flex justify-between text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">
                <span>1 rok</span><span>15 let</span>
            </div>
        </div>
    </div>

    <!-- Výsledky -->
    <div class="w-full md:w-1/2 bg-white p-6 sm:p-10 md:p-14 border-t md:border-t-0 md:border-l border-black/10
                flex flex-col justify-center">
        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray mb-6 md:mb-10">Výsledky</p>

        <p class="text-4xl sm:text-5xl md:text-6xl font-light text-bo-black leading-none" id="calc-result-bottles">125 000</p>
        <p class="text-sm md:text-base font-light text-bo-gray mt-2 mb-6 md:mb-10">plastových lahví ušetřeno</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pb-6 md:pb-10 border-b border-black/10">
            <div>
                <p class="text-lg sm:text-xl md:text-2xl font-light text-bo-black" id="calc-result-waste">3 125</p>
                <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">kg plastového odpadu</p>
            </div>
            <div>
                <p class="text-lg sm:text-xl md:text-2xl font-light text-bo-black" id="calc-result-co2">10 250</p>
                <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">kg CO₂ emisí</p>
            </div>
            <div>
                <p class="text-lg sm:text-xl md:text-2xl font-light text-bo-black" id="calc-result-money">1 468 750</p>
                <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-light mt-1">Úspora oproti balené vodě (Kč)</p>
            </div>
        </div>

        <a href="#poptavka" class="btn-primary-light mt-6 md:mt-10 self-start text-center">
            Chci nezávaznou nabídku
        </a>
    </div>
</div>