<table width="100%" style="border:1px solid #000">
    <thead>
        <tr>
            <th width="5" style="font-weight:bold;background-color:#b2e0f7">NO</th>
            <th width="25" style="font-weight:bold;background-color:#b2e0f7">NOMOR TTB</th>
            <th width="25" style="font-weight:bold;background-color:#b2e0f7">OPERATOR</th>
            <th width="25" style="font-weight:bold;background-color:#b2e0f7">PENERIMA</th>
            <th width="25" style="font-weight:bold;background-color:#b2e0f7">DEPT. PENGAMBIL</th>
	        <th width="15" style="font-weight:bold;background-color:#b2e0f7">KODE BARANG</th>
            <th width="40" style="font-weight:bold;background-color:#b2e0f7">NAMA BARANG</th>
            <th width="15" style="font-weight:bold;background-color:#b2e0f7">PART NUMBER</th>
            <th style="font-weight:bold;background-color:#b2e0f7">QTY</th>
            <th style="font-weight:bold;background-color:#b2e0f7">SATUAN</th>
            <th style="font-weight:bold;background-color:#b2e0f7">PENGGUNAAN</th>
            <th width="20" style="font-weight:bold;background-color:#b2e0f7">TGL PEMAKAIAN</th>
            <th width="20" style="font-weight:bold;background-color:#b2e0f7">PEMAKAI</th>
            <th style="font-weight:bold;background-color:#b2e0f7">HARGA</th>
            <th style="font-weight:bold;background-color:#b2e0f7">CATATAN</th>
        </tr>
    </thead>
    <tbody>
    @php 
        $no = 1
    @endphp
    @foreach($ttb as $val)
        <?php 
            $row      = count($val);
            $rowspan  = false;
            if($row > 1){
                $rowspan  = false;
            }
            $first = 1;
        ?>
        @foreach($val as $item)
            <tr>
                @if($first == 1 && $rowspan)
                    <td rowspan="{{ $row }}" style="vertical-align:top;text-align:center">{{ $no }}</td>
                @else
                     <td style="vertical-align:top;text-align:center">{{ $no }}</td>
                @endif
                <td>{{ $item->doc_no }}</td>
                <td>{{ $item->operator }}</td>
                <td>{{ $item->received }}</td>
                <td>{{ $item->cc_pengambil_code }}. {{ $item->cc_pengambil_name }}</td>
		        <td>{{ $item->productCode }}</td>
                <td>{{ $item->productName }}</td>
                <td>{{ $item->productPartNumber }}</td>
                <td style="text-align:right">{{ $item->qty }}</td>
                <td>{{ $item->measure }}</td>
                <td>{{ $item->usage == 1 ? "Perusahaan" : "Perorangan" }}</td>
                <td>{{ date('d/m/Y',strtotime( $item->date_of_issue)) }}</td>
                <td>{{ $item->cc_pemakai_code }}. {{ $item->cc_pemakai_name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->description }}</td>
            </tr>
            @php 
                $first++;
            @endphp
        @endforeach
        @php 
            $no++
        @endphp
    @endforeach
    </tbody>
</table>

