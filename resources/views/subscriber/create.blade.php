<x-layouts.app>
    <x-slot name="header">
        <x-h2> {{ __('Email List') }} > {{ __('Subscribers') }} >  {{ __('Create Subscriber') }} </x-h2>
    </x-slot>

    <x-card>
        <x-form :action="route('subscribers.store',$emailList)" post>

            <div>
                <x-input-label for="title" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                    autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="title" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="text" name="email" :value="old('email')"
                    autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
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
