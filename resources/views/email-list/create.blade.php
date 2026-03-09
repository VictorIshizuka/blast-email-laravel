<x-layouts.app>
    <x-slot name="header">
        <x-h2> {{ __('Email List') }} > {{ __('Create Email List') }} </x-h2>
    </x-slot>

    <x-card title="Create Email List">
        <x-form :action="route('email-list.store')" post enctype="multipart/form-data">
            <div>
                <x-input-label for="title" :value="__('Title')" />
                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')"
                    autofocus />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="file" :value="__('List File')" />
                <x-text-input id="file" class="block mt-1 w-full" type="file" name="listFile" accept=".csv" autofocus />
                <x-input-error :messages="$errors->get('listFile')" class="mt-2" />
            </div>

            <div class="flex items-center space-x-4">
                <x-secondary-button type="reset">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-primary-button type="submit">
                    {{ __('Salve') }}
                </x-primary-button>
            </div>
        </x-form>

    </x-card>
</x-layouts.app>
