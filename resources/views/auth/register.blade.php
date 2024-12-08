@extends('layouts.app')
@section('content')

<div class="max-w-md text-center">
  <h2 class="mb-8 text-2xl font-bold md:mb-5 md:text-5xl lg:mb-10">Sign Up</h2>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mx-auto mb-5 max-w w-[500px] pb-5 bg-white rounded-lg shadow-md px-20 py-10 items-center justify-center">
        <form name="wf-form-password" method="get">
            <div class="relative mb-4">
                <input id="name" type="text" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-4 pl-14 text-sm text-black placeholder:text-gray  @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Name" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
            <div class="relative mb-4">
                <input id="username" type="text" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-4 pl-14 text-sm text-black placeholder:text-gray  @error('name') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="Username" required autocomplete="username" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
            <div class="relative mb-4">
                <input id="phone" type="number" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-4 pl-14 text-sm text-black placeholder:text-gray  @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required autocomplete="phone" autofocus>
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
            <div class="relative mb-4">
                <input id="email" type="email" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-4 pl-14 text-sm text-black placeholder:text-gray @error('email') is-invalid @enderror" placeholder="Email Address" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus/>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
            <div class="relative mb-4">
                <input id="password" type="password" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-6 pl-14 text-sm text-black placeholder:text-gray @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Password (min 8 characters)"/>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
            </div>
            <div class="relative mb-4">
                <input id="password_confirmation" type="password" class="mb-4 block h-9 w-full rounded-md border border-solid border-gray px-3 py-6 pl-14 text-sm text-black placeholder:text-gray @error('password') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password"/>
            </div>
            <div class="relative mb-4 flex justify-center items-center">
                <label for="role">Role: </label>
                <select name="role" class="mb-2 h-12 w-36 ml-12 border border-solid border-gray text-sm text-black" required>
                    <option value="restaurantOwner">Restaurant Owner</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <input type="submit" value="Register" class="inline-block w-full cursor-pointer items-center bg-darkBlue rounded-lg px-6 py-3 mb-3 text-center font-semibold text-white" />
                <p class="text-sm text-gray-500 sm:text-sm"> Already have an account? 
                    <a href="{{ route('login') }}" class="font-bold text-black underline">Log In now!</a>
                </p>
      </div>
    </form>
</div>

@endsection