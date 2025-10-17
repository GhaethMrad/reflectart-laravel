@extends('Layout.main')

@section('title')
    Public Information
@endsection

@section('body')
   






    {{-- Code --}}
    <div class="page-header">
        <h3 class="fw-bold mb-3">About Refelectart</h3>
        <ul class="breadcrumbs mb-3">
            <li class="nav-home">
                <a href="{{ route('home') }}">
                    <i class="bi bi-house"></i>
                </a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}">Home</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('public_information.index') }}">public information</a>
            </li>
        </ul>
    </div>

    <div class="card" style="background-color: #222224; color: #ffffff;">

        <div class="card-header">
            <div class="card-title text-center" style="background-color: #222224; color: #ffffff;">All Infromation In
                Refelectart </div>
        </div>
    </div>
    @foreach ($information as $information)
        <form action="{{ route('public_information.update', $information->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div>
                <div class="container">
                    <div class="card">

                        <div class="card-header">
                            <div class="card-title">Descriptions</div>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex align-items-start">
                                <!-- About Us -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="mb-3"><b>About Us Description</b></label>
                                        <textarea class="form-control" id="description_about" name="description_about" rows="10">
                                            {{ old('description_about', $information->description_about) }}
                                        </textarea>
                                        {{-- @error('description_about')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror --}}
                                        <div >
                                            <label ><b style="color : #b5872c">Current About Us Description:</b></label>
                                            <p class="mt-3">{{ $information->description_about }}</p>
                                        
                                        </div>
                                    </div>
                                </div>

                                <!-- Team Description -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="mb-3"><b>Team Description</b></label>
                                        <textarea class="form-control" id="description_team" name="description_team" rows="10">
                                        {{ old('description_team', $information->description_team) }}
                                    </textarea>
                                        {{-- @error('description_team')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror --}}
                                        <div >
                                            <label ><b style="color : #b5872c">Current Team Description:</b></label>
                                            <p class="mt-3">{{ $information->description_team }}</p>
                                        
                                        </div>
                                    </div>
                                </div>

                                <!-- Services Description -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="mb-3"><b>Services Description</b></label>
                                        <textarea class="form-control" id="description_service" name="description_service" rows="10">
                                            {{ old('description_service', $information->description_service) }}
                                        </textarea>
                                        <div >
                                            <label ><b style="color : #b5872c">Current Services Description:</b></label>
                                            <p class="mt-3">{{ $information->description_service }}</p>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-action text-center">
                            <button class="btn btn-primary " style="border-radius: 12px ;color:#ffffff">Edit</button>
                        </div>
                    </div>
                </div>
            </div>


            <div>

                <div class="container">
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">Addresses</div>
                            </div>

                            <div class="card-body">
                                <div class="row d-flex align-items-start">
                                    <!-- First Address -->
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label class="mb-3"><b>The First Address</b></label>
                                            <textarea class="form-control" name="description_addresse_1" id="description_addresse_1" rows="5">
                                                {{ old('description_addresse_1', $information->description_addresse_1) }}
                                            </textarea>
                                            <div >
                                                <label ><b style="color : #b5872c">Current The First Address Description:</b></label>
                                                
                                                <p class="mt-3">{{ $information->description_addresse_1 }}</p>
                                            
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Second Address -->
                                    <div class="col-md-6 col-lg-6">
                                        <div class="form-group">
                                            <label class="mb-3"><b>The Second Address</b></label>
                                            <textarea class="form-control" name="description_addresse_2" id="description_addresse_2" rows="5">
                                                {{ old('description_addresse_2', $information->description_addresse_2) }}
                                            </textarea>
                                            <div >
                                                <label ><b style="color : #b5872c">Current The Second Address Description:</b></label>
                                                
                                                <p class="mt-3">{{ $information->description_addresse_2 }}</p>
                                            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-action text-center">
                                <button class="btn btn-primary " style="border-radius: 12px  ;color:#ffffff">Edit</button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div>

                <div class="container">
                    <div>
                        <div class="col-md-12">
                            <div class="card">

                                <div class="card-header">
                                    <div class="card-title">Contact Information</div>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label >Email Address</label>
                                                <input type="email" class="form-control" name="email"
                                                    value="{{ old('email', $information->email) }}"
                                                    placeholder="Enter Email">
                                            
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label><b style="color : #b5872c">Current Email:</b></label>
                                            <p>{{ $information->email }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Mobile Phone and WhatsApp</label>
                                                <input type="text" class="form-control" name="phone"
                                                    value="{{ old('phone', $information->phone) }}"
                                                    placeholder="Enter Phone">
                                             
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label><b style="color : #b5872c">Current Phone:</b></label>
                                            <p>{{ $information->phone }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Facebook and Instagram Account</label>
                                                <input type="text" class="form-control"
                                                    name="account_Fecbook_instgram"
                                                    value="{{ old('account_Fecbook_instgram', $information->account_Fecbook_instgram) }}"
                                                    placeholder="Enter Account">
                                              
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label><b style="color : #b5872c">Current Account:</b></label>
                                            <p>{{ $information->account_Fecbook_instgram }}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Website URL</label>
                                                <input type="text" class="form-control" name="website_url"
                                                    value="{{ old('website_url', $information->website_url) }}"
                                                    placeholder="Enter Website URL">
                                              
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label><b style="color : #b5872c">Current URL:</b></label>
                                            <p>{{ $information->website_url }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-action text-center">
                                    <button class="btn btn-primary" style="border-radius: 12px  ;color:#ffffff">Edit</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </form>
    @endforeach
@endsection
