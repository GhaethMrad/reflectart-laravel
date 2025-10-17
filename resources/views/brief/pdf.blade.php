<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Brief Details For Manger </title>

    <style>
        /* General styles */
        body {
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            font-family: 'XBRiyaz', sans-serif;
            direction: rtl;
            text-align: right;
        }

        /* .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: #ffffff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        } */

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 1.8rem;
            margin: 0;
            color: #333;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .details-table th,
        .details-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        .details-table th {
            background-color: #222224;
            color: #fff;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .details-table td {
            font-size: 0.875rem;
            color: #333;
        }

        .details-table tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .details-table tbody tr:hover {
            background-color: #f1f1f1;
        }


        /* Responsive design */
        @media (max-width: 768px) {

            .details-table th,
            .details-table td {
                font-size: 0.75rem;
                padding: 10px;
            }


        }


    </style>
</head>

<body>
    <div class="header">
        <h1 style="background-color: #222224 ;color:#b5872c">Brief Details For Manger in {{ $brief->date }}</h1>
    </div>

    <table class="details-table">
        <tbody>
            <tr>
                <th>client Type</th>
                <td>{{ $brief->client_type }}</td>
            </tr>

            <tr>
                <th>client Name</th>
                <td>{{ $brief->client_name }}</td>
            </tr>
            <tr>
                <th>Company Name</th>
                <td>{{ $brief->company_name }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $brief->phone }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $brief->email }}</td>
            </tr>
            <tr>
                <th>Website Url </th>
                <td>{{ $brief->website_url }}</td>
            </tr>
            <tr>
                <th>Company Work</th>
                <td>{{ $brief->company_work }}</td>
            </tr>
            <tr>
                <th>Company brief </th>
                <td>{{ $brief->company_brief }}</td>
            </tr>
            <tr>
                <th>Project Name </th>
                <td>{{ $brief->project_name }}</td>
            </tr>
            <tr>
                <th>Project Type</th>
                <td>{{ $brief->project_type }}</td>
            </tr>
            <tr>
                <th>About Project </th>
                <td>{{ $brief->about_project }}</td>
            </tr>
            <tr>
                <th>Logo Type </th>
                <td>{{ $brief->logo_type }}</td>
            </tr>
            <tr>
                <th>Colors favorite </th>
                <td>{{ $brief->colors_favorite }}</td>
            </tr>
            <tr>
                <th>Old Logos</th>
                <td>
                    <div class="image-group">
                        @if (empty($brief->path_logo) & empty($brief->path_logo1) & empty($brief->path_logo2))
                            <p>There aren't any logos</p>
                        @else
                            <div>
                                @if (empty($brief->path_logo))
                                    <p></p>
                                @else
                                    <img src="{{ $brief->path_logo }}" alt="Logo 1" width="120" height="100">
                                @endif
                            </div>
                            <div>
                                @if (empty($brief->path_logo1))
                                    <p></p>
                                @else
                                    <img src="{{ $brief->path_logo1 }}" alt="Logo 2" width="120" height="100">
                                @endif

                            </div>
                            <div>
                                @if (empty($brief->path_logo2))
                                    <p></p>
                                @else
                                    <img src="{{ $brief->path_logo2 }}" alt="Logo 3" width="120" height="100">
                                @endif

                            </div>
                        @endif
                    </div>

                </td>
            </tr>
            <tr>
                <th>For Who </th>
                <td>{{ $brief->for_who }}</td>
            </tr>

            <tr>
                <th>Special Audience </th>
                @if (@empty($brief->special_audience))
                    <td> There isn't any information</td>
                @else
                    <td>{{ $brief->special_audience }}</td>
                @endif
            </tr>

            <tr>
                <th>Kind Logo </th>
                <td>{{ $brief->kind_logo }}</td>
            </tr>

            <tr>
                <th>Special Idea </th>
                @if (@empty($brief->special_idea))
                    <td> There isn't any information</td>
                @else
                    <td>{{ $brief->special_idea }}</td>
                @endif
            </tr>
            <tr>
                <th>Final Deadline </th>
                <td>{{ $brief->final_deadline }}</td>
            </tr>


        </tbody>
    </table>

</body>

</html>
