<h3>Customers</h3>
<table border="1">
<thead>
    <tr>
        <th>No</th>
        <th>Customers Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>
            <a href="{{ route('customer.create') }}">+Create Customers</a>
        </th>
</thead>
<tbody>
    @foreach ($customers as $v)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{$v->name}}</td>
        <td>{{$v->phone}}</td>
        <td>{{ $v->address }}</td>
        <td>
            <form action = "{{route('customer.destroy', $v->customer_id)}}" method="POST" style="display:inline">
            {{ csrf_field() }}
            @method('DELETE')
            <a href="{{ route('customer.edit', $v->customer_id)}}">Edit</a>
            <button type="submit" onclick="return confrim('Are you sure you want to delete this category?')">delete</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
