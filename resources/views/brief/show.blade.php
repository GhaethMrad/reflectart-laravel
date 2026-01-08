@extends('Layout.main')

@section('title')
    Breif {{ $brief->client_name }}
@endsection

@section('body')

    {{-- path --}}
    <div class="page-header">
        <h3 class="fw-bold mb-3">Tables</h3>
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
                <a href="{{ route('briefs.index') }}">Briefs</a>
            </li>
            <li class="separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="nav-item">
                <a href="{{ route('briefs.show', $brief->id) }}">Brief {{ $brief->email }}</a>
            </li>

        </ul>
    </div>
    <div class="container">
        <div class="page-inner">



            <div class="d-flex justify-content-between align-items-center">
                <a class="btn " style="color: #222224; background-color: #b5872c; border-radius: 12px"
                    href="{{ route('briefs.export', $brief->id) }}">
                    <i class="fa fa-file-pdf"></i>
                    EXPORT For Manger
                </a>
                <a class="btn " style="color: white; background-color: #222224; border-radius: 12px"
                    href="{{ route('briefs.export_designer', $brief->id) }}">
                    <i class="fa fa-file-pdf"></i>
                    EXPORT For Designer
                </a>
            </div>

            <br>



            <div class="main-container">

                <div class="img">
                    <img src="{{ asset('assets_Login/img/show_bdf/header.png') }}" alt="Header Image">
                </div>
                <div class="flex-row-afef">
                    <span class="new-client">{{ $brief->client_type }} clinet</span><span
                        class="date">{{ $brief->date }}</span>
                </div>
                <div class="flex-row-f">
                    <div class="rectangle">
                        <span class="client-name">CLIENT NAME</span>
                    </div>
                    <div class="rectangle-1">
                        <span class="client-name-arabic"> {{ $brief->client_name }} </span>
                    </div>
                    <div class="rectangle-2">
                        <span class="client-name-label">اسم العميل </span>
                    </div>
                </div>
                <div class="flex-row">
                    <div class="rectangle-3">
                        <span class="client-name">COMPANY NAME</span>
                    </div>
                    <div class="rectangle-4">
                        <span class="company-name-text">{{ $brief->company_name }}</span>
                    </div>
                    <div class="rectangle-5">
                        <span class="company-name-label">اسم الشركة </span>
                    </div>
                </div>
                <div class="flex-row-fdbd">
                    <div class="rectangle-6"><span class="client-name">MOBILE</span></div>
                    <div class="rectangle-7"><span class="span">{{ $brief->phone }}</span></div>
                    <div class="rectangle-8"><span class="span-9">المحمول</span></div>
                </div>
                <div class="flex-row-fa">
                    <div class="rectangle-a"><span class="client-name">E-MAIL</span></div>
                    <div class="rectangle-c">
                        <span class="span-d">{{ $brief->email }}</span>
                    </div>
                    <div class="rectangle-e">
                        <span class="span-f">البريد الالكتروني</span>
                    </div>
                </div>
                <div class="flex-row-eb">
                    <div class="rectangle-10"><span class="client-name">WEBSITE</span></div>
                    <div class="rectangle-12">
                        <span class="span-13">{{ $brief->website_url }}</span>
                    </div>
                    <div class="rectangle-14">
                        <span class="span-15">الموقع الالكتروني </span>
                    </div>
                </div>
                <div class="flex-row-aa">
                    <div class="rectangle-16">
                        <span class="client-name">COMPANY WORK</span>
                    </div>
                    <div class="rectangle-18"><span class="span-19">{{ $brief->company_work }}</span></div>
                    <div class="rectangle-1a">
                        <span class="company-work">عمل الشركة </span>
                    </div>
                </div>
                <div class="flex-row-ad">
                    <div class="rectangle-1b">
                        <span class="lorem-ipsum-text">{{ $brief->company_brief }}</span>
                    </div>
                    <div class="rectangle-1c">
                        <span class="company-overview">نبذة عن الشركة </span><span class="company-brief">COMPANY
                            BRIEF</span>
                    </div>
                    <div class="rectangle-1d"></div>
                    <div class="rectangle-1e"></div>
                </div>
                <div class="line-1f"></div>
                <div class="flex-row-ea">
                    <div class="rectangle-20">
                        <span class="client-name">PROJECT NAME</span>
                    </div>
                    <div class="rectangle-21"><span class="alsamman">{{ $brief->project_name }}</span></div>
                    <div class="rectangle-22">
                        <span class="project-name-ar">اسم المشروع</span>
                    </div>
                </div>
                <div class="flex-row-cf">
                    <div class="rectangle-23">
                        <span class="client-name">PROJECT TYPE</span>
                    </div>
                    <div class="rectangle-24"><span class="jjdskjs">{{ $brief->project_type }}</span></div>
                    <div class="rectangle-25"><span class="span-26">نوع المشروع</span></div>
                </div>
                <div class="flex-row-afe">
                    <div class="rectangle-27">
                        <span class="span-28">{{ $brief->about_project }}</span>
                    </div>
                    <button class="button">
                        <span class="about-project">ABOUT PROJECT</span><span class="span-2a">نبذة عن المشروع</span>
                    </button>
                    <div class="rectangle-2c"></div>
                </div>
                <div class="line-2d"></div>
                <div class="screenshot-2e">
                    <div class="img">
                        <img src="{{ asset('assets_Login/img/show_bdf/Logo_Type.png') }}" alt="Header Image">
                    </div>
                </div>
                <span class="iconic-logo">{{ $brief->logo_type }}</span>
                <div class="line-1f"></div>

                <div class="flex-row-b">

                    @if (empty($brief->path_logo) & empty($brief->path_logo1) & empty($brief->path_logo2))
                        <p style="color: white">There aren't any logos</p>
                    @else
                        <div class="screenshot-2f">
                            @if (empty($brief->path_logo))
                                <p style="color: white"></p>
                            @else
                                <a href="{{ asset($brief->path_logo) }}" target="_blank">

                                    <img src="{{ asset($brief->path_logo) }}" alt="Logo 1" width="120"
                                        height="100">
                                </a>
                            @endif
                        </div>
                        <div class="screenshot-2f">
                            @if (empty($brief->path_logo1))
                                <p style="color: white"></p>
                            @else
                            <a href="{{ asset($brief->path_logo1) }}" target="_blank">
                                <img src="{{ asset($brief->path_logo1) }}" alt="Logo 2" width="120"
                                    height="100">
                            </a>
                            @endif

                        </div>
                        <div class="screenshot-2f">
                            @if (empty($brief->path_logo2))
                                <p style="color: white"></p>
                            @else
                            <a href="{{ asset($brief->path_logo2) }}" target="_blank">
                                <img src="{{ asset($brief->path_logo2) }}" alt="Logo 3" width="120"
                                    height="100">
                            </a>
                            @endif

                        </div>
                    @endif

                </div>
                <div class="line-1f"></div>

                <div class="flex-row-f-31">
                    <div class="rectangle-32">
                        <span class="dark" style="color:#fff">{{ $brief->colors_favorite }}</span>
                    </div>
                    <div class="screenshot-34">

                        {{-- <img src="{{ asset('assets_Login/img/show_bdf/f_C.png') }}" alt="Header Image">
                             --}}
                        <p style="color:#fff;background-color:#b28429;border-radius: 12px ;text-align: center "
                            style="">الألوان المفضلة</p>


                    </div>
                </div>
                <div class="flex-row-aff">
                    <div class="rectangle-35"><span class="all" style="color:#fff">{{ $brief->for_who }}</span></div>
                    <div class="screenshot-36">


                        {{-- <img src="{{ asset('assets_Login/img/show_bdf/a_f.png') }}" alt="Header Image"> --}}
                        <p style="color:#fff;background-color:#b28429;border-radius: 12px ;text-align: center "
                            style="">الجمهور المستهدف </p>

                    </div>
                </div>
                <div class="flex-row-bd">
                    <div class="rectangle-37"><span class="jjdskjs-38">
                            @if (@empty($brief->special_audience))
                                <td> There isn't any information</td>
                            @else
                                <td>{{ $brief->special_audience }}</td>
                            @endif
                        </span></div>
                    <div class="rectangle-39">
                        <span class="special-audience">جمهور خاص </span>
                    </div>
                </div>
                <div class="flex-row-3a">
                    <button class="rectangle-3b"><span class="fun">{{ $brief->kind_logo }}</span></button>
                    <div class="screenshot-3c">
                        <div class="img">
                            <img src="{{ asset('assets_Login/img/show_bdf/Type_pe.png') }}" alt="Header Image">
                        </div>
                    </div>
                </div>
                <div class="rectangle-3d">
                    <div class="rectangle-3e"><span class="jjdskjs-3f">
                            @if (@empty($brief->special_idea))
                                <td> There isn't any information</td>
                            @else
                                <td>{{ $brief->special_idea }}</td>
                            @endif
                        </span></div>
                    <span class="special-idea">فكرة خاصة</span>
                </div>
                <div class="line-40"></div>
                <div class="flex-row-41">
                    <span class="date-42">{{ $brief->final_deadline }}</span><button class="rectangle-43">
                        <span class="final-deadline">الموعد النهائي</span></button><span class="final-deadline-44">FINAL
                        DEADLINE</span>
                </div>
            </div>
        </div>
    </div>
@endsection
