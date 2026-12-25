<div x-data="accordion()" class="accordion-item mb-2">
    <h2 class="accordion-header">
        <button
            class="accordion-button bg-light text-dark fw-bold collapsed"
            type="button"
            @click="toggle"
            :aria-expanded="open"
        >
            {{ $title }}
        </button>
    </h2>
    <div
        x-show="open"
        x-collapse
        class="accordion-collapse collapse"
    >
        <div class="accordion-body">
            {{ $slot }}
        </div>
    </div>
</div>
