<x-app-layout>

@section('title', __('messages.create_request'))


<div class="container-fluid">


    <div class="mb-4">

        <h3 class="fw-bold">
            {{ __('messages.create_request') }}
        </h3>

        <p class="text-muted">
            {{ __('messages.create_request_subtitle') }}
        </p>

    </div>





    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">


            <form method="POST" action="{{ route('tickets.store') }}">

                @csrf



                {{-- Title --}}

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        {{ __('messages.request_title') }}
                    </label>


                    <input 
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="{{ __('messages.request_title_placeholder') }}"
                    value="{{ old('title') }}"
                    >


                    @error('title')

                    <small class="text-danger">
                        {{ $message }}
                    </small>

                    @enderror


                </div>






                {{-- Description --}}

                <div class="mb-3">


                    <label class="form-label fw-bold">
                        {{ __('messages.request_description') }}
                    </label>


                    <textarea
                    name="description"
                    rows="5"
                    class="form-control"
                    placeholder="{{ __('messages.request_description_placeholder') }}"
                    >{{ old('description') }}</textarea>



                </div>






                {{-- Department --}}

                <div class="mb-3">

                    <label class="form-label fw-bold">
                        {{ __('messages.request_department') }}
                    </label>

                    <select
                    name="department_id"
                    class="form-select"
                    >

                        <option value="">
                            {{ __('messages.choose_department') }}
                        </option>

                        @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                        @endforeach

                    </select>

                    @error('department_id')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror

                </div>




                {{-- Priority --}}


                <div class="mb-3">


                    <label class="form-label fw-bold">
                        {{ __('messages.request_priority') }}
                    </label>


                    <select 
                    name="priority"
                    class="form-select"
                    >


                        <option value="low">
                            {{ __('messages.priority_low') }}
                        </option>


                        <option value="medium" selected>
                            {{ __('messages.priority_medium') }}
                        </option>


                        <option value="high">
                            {{ __('messages.priority_high') }}
                        </option>


                        <option value="urgent">
                            {{ __('messages.priority_urgent') }}
                        </option>


                    </select>


                </div>







                {{-- Buttons --}}


                <div class="d-flex gap-2">


                    <button class="btn btn-primary px-4">

                        <i class="bi bi-check-circle"></i>

                        {{ __('messages.submit_request') }}

                    </button>



                    <a 
                    href="{{ route('tickets.index') }}"
                    class="btn btn-light px-4">

                        {{ __('messages.cancel') }}

                    </a>



                </div>



            </form>



        </div>

    </div>


</div>



</x-app-layout>