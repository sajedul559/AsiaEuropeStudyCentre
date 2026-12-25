{{-- Content Card Section --}}
<div class="accordion-item mb-2">
    <h2 class="accordion-header" id="contentCardHeading">
        <button class="accordion-button bg-light text-dark fw-bold collapsed" type="button"
            data-bs-toggle="collapse" data-bs-target="#contentCard" aria-expanded="false"
            aria-controls="contentCard">
            {{ __('Card Section') }}
        </button>
    </h2>
    <div id="contentCard" class="accordion-collapse collapse" aria-labelledby="contentCardHeading"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">

            <template x-for="(card, cardIndex) in sections?.card?.contents?.items" :key="cardIndex">
                <div class="card-section p-3 border rounded mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Item <span x-text="cardIndex + 1"></span></span>
                        <button class="btn btn-sm btn-danger"
                            type="button" @click="removeCardItem(cardIndex)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>

                    <!-- Hidden input for storing the old image -->
                    <input type="hidden" x-model="card.old_img"
                        :name="`sections[card][items][${cardIndex}][old_img]`"
                        x-init="card.old_img = card.img || ''" />

                    <!-- Card Title -->
                    <input type="hidden" x-model="card.id"
                        :name="`sections[card][items][${cardIndex}][id]`" />
                    <div class="form-group mb-3">
                        <label>Card Title</label>
                        <input type="text"
                            x-model="card.card_title"
                            :name="`sections[card][items][${cardIndex}][card_title]`"
                            class="form-control"
                            placeholder="Enter title" />
                    </div>

                    <!-- Card Description -->
                    <div class="form-group mb-3">
                        <label>Card Description</label>
                        <textarea
                            x-model="card.description"
                            :name="`sections[card][items][${cardIndex}][description]`"
                            class="form-control" rows="3" placeholder="Enter description"></textarea>
                    </div>

                    <!-- Card Image -->
                    <div class="form-group mb-3">
                        <label>Card Image</label>
                        <input type="file"
                            :name="`sections[card][items][${cardIndex}][img]`"
                            accept="image/*"
                            class="form-control"
                            @change="handleFileInput(`sections.card.contents.items.${cardIndex}.img`, $event)">

                        <!-- Image Preview -->
                        <div class="mt-2" x-show="card.img">
                            <img :src="card.img_url ?? card.img" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    </div>
                </div>
            </template>

            <!-- Status Toggle and Add Card Button at the Bottom -->
            <div class="d-flex flex-column align-items-start mt-3">
                <!-- Status Toggle -->
                <div class="form-group d-flex align-items-center mb-2">
                    <p class="mb-1 me-3">{{ __('Status') }}</p>
                    <input name="sections[card][status]"
                        {{ old('sections.card.status', $card['status'] ?? '') == 'active' ? 'checked' : '' }}
                        class="form-check form-switch" type="checkbox" id="switch2" switch="none"
                        value="active">
                    <label class="form-label" for="switch2" data-on-label="On"
                        data-off-label="Off"></label>
                </div>

                <!-- Add Card Button below -->
                <button @click="addNewCard()" type="button"
                    class="btn btn-sm btn-success">
                    <i class="fa fa-plus-circle"></i> Add Card
                </button>
            </div>


        </div>
    </div>
</div>
