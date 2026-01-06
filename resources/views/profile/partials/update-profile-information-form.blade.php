<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">

        <!-- Phone -->
        <div class="mt-4">
            <label for="phone">Số điện thoại</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="mt-1 block w-full border rounded">
        </div>

        <!-- Address -->
        <div class="mt-4">
            <label for="address">Địa chỉ</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}"
                class="mt-1 block w-full border rounded">
        </div>


        <button type="submit">Save</button>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
