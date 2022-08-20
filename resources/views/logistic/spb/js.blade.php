<script>

$(document).ready(function() {

    var id      = "{{ $id }}";
    var qty_lpb = "{{ $qty }}";
    var inc     = "{{ $i }}";

    $("#qty_koli_{{$id}}{{$i}}").keyup(function(){
       
        $('.product_{{$id}}').css("background-color", "#fff"); 
        var qty_spb = $(".qty_koli_{{$id}}");
        var total   = 0;
        for(var i=0;i<qty_spb.length;i++){

            var vl  = qty_spb[i].value;
            if(!isNaN(vl) && vl.length!=0){
                total +=parseInt(vl);
            }
        }
        if(parseInt(total) > parseInt(qty_lpb)){
            Swal.fire(
            'Peringatan!',
                'QTY SPB tidak boleh melebihi QTY LPB',
                'warning'
            );
            $("#qty_koli_{{$id}}{{$i}}").val('');
            $('.product_{{$id}}').css("background-color", "#ffd5d5");
        }else{
            var val = $(this).val();
            $("#actual_qty_koli_{{$id}}{{$i}}").val(val);
            $("#total_qty_koli_{{$id}}").val(total);
        }
        
    });

    $("#no_koli_{{$id}}{{$i}}").keyup(function(){
        var val = $(this).val();
        $("#actual_no_koli_{{$id}}{{$i}}").val(val);
    });


});
</script>
