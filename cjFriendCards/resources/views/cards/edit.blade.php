@extends('layout')

@section('title', 'Edit Friendship Card')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-primary-dark">Edit Friendship Card</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Edit Form -->
    <div class="lg:col-span-2">
        <div class="bg-primary-light rounded-lg shadow p-6 border border-primary-accent">
            <form action="{{ route('cards.update', $card) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-primary-dark mb-2">First Name *</label>
                        <input type="text" name="first_name" id="first_name" @error('first_name') aria-invalid="true" aria-describedby="first_name-error" @enderror value="{{ old('first_name', $card->first_name) }}" required
                               class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                        @error('first_name')
                            <p id="first_name-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-primary-dark mb-2">Last Name *</label>
                        <input type="text" name="last_name" id="last_name" @error('last_name') aria-invalid="true" aria-describedby="last_name-error" @enderror value="{{ old('last_name', $card->last_name) }}" required
                               class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                        @error('last_name')
                            <p id="last_name-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="unique_name" class="block text-sm font-medium text-primary-dark mb-2">Unique Name * <span class="text-primary-danger text-sm">(auto-generated)</span></label>
                    <input type="text" name="unique_name" id="unique_name" @error('unique_name') aria-invalid="true" aria-describedby="unique_name-error" @enderror value="{{ old('unique_name', $card->unique_name) }}" required
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('unique_name')
                        <p id="unique_name-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="address" class="block text-sm font-medium text-primary-dark mb-2">Address</label>
                    <input type="text" name="address" id="address" @error('address') aria-invalid="true" aria-describedby="address-error" @enderror value="{{ old('address', $card->address) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('address')
                        <p id="address-error" role="alert" class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="block text-sm font-medium text-primary-dark mb-2">Phone</label>
                    <input type="text" name="phone" id="phone" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror value="{{ old('phone', $card->phone) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('phone')
                        <p id="phone-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email_work" class="block text-sm font-medium text-primary-dark mb-2">Email (Work)</label>
                    <input type="email" name="email_work" id="email_work" @error('email_work') aria-invalid="true" aria-describedby="email_work-error" @enderror value="{{ old('email_work', $card->email_work) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('email_work')
                        <p id="email_work-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email_personal" class="block text-sm font-medium text-primary-dark mb-2">Email (Personal)</label>
                    <input type="email" name="email_personal" id="email_personal" @error('email_personal') aria-invalid="true" aria-describedby="email_personal-error" @enderror value="{{ old('email_personal', $card->email_personal) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('email_personal')
                        <p id="email_personal-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email_extra1" class="block text-sm font-medium text-primary-dark mb-2">Email (Extra 1)</label>
                    <input type="email" name="email_extra1" id="email_extra1" @error('email_extra1') aria-invalid="true" aria-describedby="email_extra1-error" @enderror value="{{ old('email_extra1', $card->email_extra1) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('email_extra1')
                        <p id="email_extra1-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email_extra2" class="block text-sm font-medium text-primary-dark mb-2">Email (Extra 2)</label>
                    <input type="email" name="email_extra2" id="email_extra2" @error('email_extra2') aria-invalid="true" aria-describedby="email_extra2-error" @enderror value="{{ old('email_extra2', $card->email_extra2) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('email_extra2')
                        <p id="email_extra2-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email_extra3" class="block text-sm font-medium text-primary-dark mb-2">Email (Extra 3)</label>
                    <input type="email" name="email_extra3" id="email_extra3" @error('email_extra3') aria-invalid="true" aria-describedby="email_extra3-error" @enderror value="{{ old('email_extra3', $card->email_extra3) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">
                    @error('email_extra3')
                        <p id="email_extra3-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="birthday" class="block text-sm font-medium text-primary-dark mb-2">Birthday (dd-mm-yyyy)</label>
                    <input type="text" name="birthday_display" id="birthday" @error('birthday') aria-invalid="true" aria-describedby="birthday-error" @enderror placeholder="dd-mm-yyyy" value="{{ old('birthday', $card->birthday?->format('d-m-Y')) }}"
                           class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger"
                           pattern="\d{2}-\d{2}-\d{4}">
                    <input type="hidden" name="birthday" id="birthday_hidden" value="{{ old('birthday', $card->birthday?->format('Y-m-d')) }}">
                    <p class="text-primary-danger text-xs mt-1">Enter date as dd-mm-yyyy (e.g., 25-12-1990)</p>
                    @error('birthday')
                        <p id="birthday-error" role="alert" class="text-primary-danger text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-primary-dark mb-2">Notes</label>
                    <textarea name="notes" id="notes" @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror rows="4"
                              class="w-full px-4 py-2 border border-primary-accent rounded-lg focus:outline-none focus:border-primary-danger">{{ old('notes', $card->notes) }}</textarea>
                    @error('notes')
                        <p id="notes-error" role="alert" class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-primary-accent text-white px-6 py-2 rounded hover:brightness-110 transition">Update Card</button>
                    <a href="{{ route('cards.show', $card) }}" class="bg-primary-secondary text-primary-dark px-6 py-2 rounded hover:brightness-110 transition">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Current Info Sidebar -->
    <div>
        <div class="bg-primary-light rounded-lg shadow p-6 sticky top-8 border border-primary-accent">
            <h3 class="text-lg font-semibold text-primary-dark mb-4">Current Information</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-primary-danger">Unique Name</p>
                    <p class="text-primary-dark font-medium">{{ $card->unique_name }}</p>
                </div>
                <div>
                    <p class="text-primary-danger">Full Name</p>
                    <p class="text-primary-dark font-medium">{{ $card->full_name }}</p>
                </div>
                @if ($card->birthday)
                    <div>
                        <p class="text-primary-danger">Current Age</p>
                        <p class="text-primary-dark font-medium">{{ $card->getAge() }} years</p>
                    </div>
                @endif
                <div class="pt-4 border-t border-primary-accent mt-4">
                    <p class="text-primary-danger text-xs">Created: {{ $card->created_at->format('M d, Y') }}</p>
                    <p class="text-primary-danger text-xs">Updated: {{ $card->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Relationships Section -->
<div class="mt-8 space-y-6">
    <h2 class="text-2xl font-bold text-primary-dark">Manage Relationships</h2>

    @include('cards.partials.relationships-list', ['relationships' => $card->relationships])

    @include('cards.partials.add-relationship', ['card' => $card])
</div>
@endsection
