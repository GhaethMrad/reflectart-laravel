 @extends('Layout.main')

 @section('title')
     Dashboard
 @endsection





 @section('body')
     @php
         $newBriefsCount = \App\Models\Brief::where('is_new', true)->count();
         $newMessageCount = \App\Models\Message::where('is_new', true)->count();
     @endphp




     {{-- <div class="container">
         <div class="page-inner"> --}}

     <div class="row">
         <div class="col-12 text-center my-4 ">
             <div class="card" style="border-radius: 32px">
                 <img src="{{ asset('assets_Dashboard/img/home/Frame 9.svg') }}" class="card-img-top" alt="Services">
             </div>
         </div>
     </div>

     <!-- Notifications Section -->
     <div class="row mb-4">
         @if ($newBriefsCount > 0)
             <div class="col-12">
                 <div class="alert alert-info text-center">
                     you have a {{ $newBriefsCount }} new Brief .
                 </div>
             </div>
         @endif

         @if ($newMessageCount > 0)
             <div class="col-12">
                 <div class="alert alert-info text-center">
                     you have a {{ $newMessageCount }} new Message.
                 </div>
             </div>
         @endif
     </div>

     <div class="row text-center mb-4">
         <div class="col-sm-6 col-md-4">
             <div class="card card-stats card-round">
                 <div class="card-body">
                     <div class="icon-big text-primary">
                         <i class="fas fa-users" style="color: #b5872c"></i>
                     </div>
                     <p class="card-category">E-Mails</p>
                     <h4 class="card-title">{{ $M_Count }}</h4>
                 </div>
             </div>
         </div>

         <div class="col-sm-6 col-md-4">
             <div class="card card-stats card-round">
                 <div class="card-body">
                     <div class="icon-big text-secondary">
                         <i class="far fa-check-circle" style="color: #b5872c"></i>
                     </div>
                     <p class="card-category">Briefs</p>
                     <h4 class="card-title">{{ $B_Count }}</h4>
                 </div>
             </div>
         </div>

         <div class="col-sm-6 col-md-4">
             <div class="card card-stats card-round">
                 <div class="card-body">
                     <div class="icon-big text-info">
                         <i class="fas fa-user-check" style="color: #b5872c"></i>
                     </div>
                     <p class="card-category">Projects</p>
                     <h4 class="card-title">{{ $P_Count }}</h4>
                 </div>
             </div>
         </div>

     </div>



     {{-- <div class="container "> --}}
     <div class="row g-4">
         <div class="col-md-4">
             <div class="card" style="border-radius: 30px">
                 <img src="{{ asset('assets_Dashboard/img/home/Frame 2.svg') }}" class="card-img-top" alt="Services">
                 <div class="card-body" style="text-align: center">

                     <a href="{{ route('services.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL SERVICES</a>
                 </div>
             </div>
         </div>

         <div class="col-md-4">
             <div class="card" style="border-radius: 30px">
                 <img src="{{ asset('assets_Dashboard/img/home/Frame 3.svg') }}" class="card-img-top" alt="Categories">
                 <div class="card-body" style="text-align: center">

                     <a href="{{ route('categories.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL CATEGORIES</a>
                 </div>
             </div>
         </div>

         <div class="col-md-4">
             <div class="card" style="border-radius: 30px">
                 <img src="{{ asset('assets_Dashboard/img/home/Frame 5.svg') }}" class="card-img-top" alt="Messages">
                 <div class="card-body" style="text-align: center    ">

                     <a href="{{ route('messages.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL MESSAGES</a>
                 </div>
             </div>
         </div>

         <div class="col-md-4">
             <div class="card" style="border-radius: 30px ">
                 <img src="{{ asset('assets_Dashboard/img/home/Frame 6.svg') }}" class="card-img-top" alt="Briefs">
                 <div class="card-body " style="text-align: center">
                     <a href="{{ route('briefs.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL BRIEFS</a>
                 </div>
             </div>
         </div>

         <div class="col-md-4">
             <div class="card" style="border-radius: 30px">

                 <img src="{{ asset('assets_Dashboard/img/home/Frame 4.svg') }}" class="card-img-top" alt="Projects">
                 <div class="card-body" style="text-align: center">

                     <a href="{{ route('projects.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL PROJECTS</a>
                 </div>
             </div>
         </div>

         <div class="col-md-4">
             <div class="card" style="border-radius: 30px">

                 <img src="{{ asset('assets_Dashboard/img/home/Frame 7.svg') }}" class="card-img-top" alt="Projects">
                 <div class="card-body" style="text-align: center">

                     <a href="{{ route('clients.index') }}" class="btn btn-custom"
                         style="color:#b5872c ; font-weight: 800">GO TO ALL CLIENTS</a>
                 </div>
             </div>
         </div>



     </div>
     {{-- </div> --}}


     <br>


     <div class="row">
         <div class="col-md-12">
             <div class="card">
                 <div class="card-header">
                     <div class="card-title text-center">
                         <h1 style="color: #222224">Briefs New</h1>
                     </div>
                 </div>

                 <div class="card-body">
                     <div class="table-responsive">
                         <table class="display table table-striped table-hover text-center">
                             <thead>
                                 <tr>

                                     <th> New </th>
                                     <th>Email</th>

                                 </tr>
                             </thead>
                             <tbody>
                                 @forelse($briefs as $brief)
                                     <tr>

                                         <td><span class="rounded-circle"
                                                 style="display: inline-block;width: 8px; height: 8px; background-color: rgb(219, 34, 34);   border: 2px solid  red;   box-shadow: 0 0 4px rgba(255, 0, 0, 0.6);   vertical-align: middle;   margin-left: 5px;  ">
                                             </span></td>
                                         <td>{{ $brief->email }}</td>


                                     </tr>
                                 @empty
                                     <tr>
                                         <td colspan="10" class="text-center">No briefs New.</td>
                                     </tr>
                                 @endforelse
                             </tbody>
                         </table>
                     </div>
                 </div>
                 <div class="card-footer">
                     <div class="d-flex align-items-center">
                         <a class="btn btn-link btn-round ms-auto" href="{{ route('briefs.index') }}">
                             Show All Briefs
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="row">
         <div class="col-md-12">
             <div class="card">
                 <div class="card-header">
                     <div class="card-title text-center">
                         <h1 style="color: #222224">Messages New</h1>
                     </div>
                 </div>
                 <div class="card-body">
                     <div class="table-responsive">
                         <table class="display table table-striped table-hover text-center">
                             <thead>
                                 <tr>
                                     <th>New</th>
                                     <th>Email</th>
                                     <th>Subject</th>
                                     <th> At</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @forelse ($messages as $message)
                                     <tr>
                                         <td><span class="rounded-circle"
                                                 style="display: inline-block;width: 8px; height: 8px; background-color: rgb(219, 34, 34);   border: 2px solid  red;   box-shadow: 0 0 4px rgba(255, 0, 0, 0.6);   vertical-align: middle;   margin-left: 5px;  ">
                                             </span></td>
                                         <td>{{ $message->email }}</td>
                                         <td>{{ $message->subject }}</td>
                                         <td>{{ $message->created_at->format('Y-m-d H:i:s') }}</td>
                                     </tr>

                                 @empty
                                     <tr>
                                         <td colspan="10" class="text-center">No Meesages New.</td>
                                     </tr>
                                 @endforelse
                             </tbody>
                         </table>

                     </div>
                 </div>
                 <div class="card-footer">
                     <div class="d-flex align-items-center">
                         <a class="btn btn-link btn-round ms-auto" href="{{ route('messages.index') }}">
                             Show All Meesages
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
