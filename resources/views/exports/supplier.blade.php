

<table width="100%" style="border:1px solid #000" class="table table-bordered">
    <thead>
        <tr>
            <th width="5" style="font-weight:bold">NO</th>
            <th style="font-weight:bold">NAMA SUPPLIER</th>
            <th style="font-weight:bold">EMAIL</th>
            <th style="font-weight:bold">TELP</th>
            <th style="font-weight:bold">TERAKHIR DIPERBAHARUI</th>
            <th style="font-weight:bold">STATUS</th>
            <th style="font-weight:bold">PIC</th>
	    </tr>
    </thead>
    <tbody>
    @php 
        $no = 1
    @endphp
    @foreach($item as $val)


            <tr>
                <td>{{ $no }}</td>
                <td>{{ $val[0]->name }}</td>
		        <td>{{ $val[0]->email }}</td>
		        <td>{{ $val[0]->telp }}</td>
                <td>{{ date('d/m/Y',strtotime( $val[0]->updated_at)) }}</td>
		        <td>{{ $val[0]->status == 1 ? "Aktif" : "Non Aktif" }}</td>

                <?php 
                    for ($i= 0;$i<count($pic[$val[0]->id]);$i++) { 
                        if(isset($pic[$val[0]->id][$i])) {  ?>
                            <td>{{ $pic[$val[0]->id][$i]['pic_name'] }}</td>
                            <td>{{ $pic[$val[0]->id][$i]['pic_telp'] }}</td>
                            <td>{{ $pic[$val[0]->id][$i]['pic_email'] }}</td>
                        <?php } else{
                            echo "<td></td>  <td></td>  <td></td> ";
                        } ?>
                <?php } ?>
                
            </tr>
        @php 
            $no++
        @endphp
    @endforeach
    </tbody>
</table>

