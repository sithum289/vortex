<!DOCTYPE html>
<html>
<head>
    <title>Saved Names & Images</title>
</head>
<body>
<h1>Saved Names</h1>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>First name</th>
        <th>Last name</th>
        <th>Size</th>
        <th>Quantity</th>
        <th>Address</th>
        <th>Image</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Updated At</th>
    </tr>
    @foreach($names as $n)
        <tr>
            <td>{{ $n->id }}</td>
            <td>{{ $n->First_name }}</td>
            <td>{{ $n->Last_name }}</td>
            <td>{{ $n->Size }}</td>
            <td>{{ $n->Quantity }}</td>
            <td>{{$n->Address}}</td>
            <td style="text-align:center;">
                @php $img = $n->image; @endphp

                @if($img && file_exists(public_path('storage/images/' . $img)))
                    <img src="{{ asset('storage/images/' . $img) }}" width="100" alt="{{ $img }}">
                @elseif($img && file_exists(public_path('images/' . $img)))
                    <img src="{{ asset('images/' . $img) }}" width="100" alt="{{ $img }}">
                @else
                    <img src="{{ asset('images/default.png') }}" width="100" alt="no-image">
                @endif
            </td>
            <td>{{$n->Phone}}</td>
            <td>{{$n->Email}}</td>
            <td>{{ $n->updated_at }}</td>

        </tr>
    @endforeach
</table>
</body>
</html>


