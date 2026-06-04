<div class="card card-right mt-4">
    <div class="card-body body-pad ">

<div class="row border-wrap" id="size">

    <div class="col-md-12">
        <h4 class="mb-4 mt-4 fnt-wt-600">
            @lang('Size')

         </h4>
        </div>
</div>

        <div class="row border-wrap">
            <div class="col-md-12">
            <div class="form-row">
                <table id="myTable1" class=" table order-list">
                    <thead>
                    <tr>
                        <td width="20%">Room</td>
                        <td width="20%">Floor</td>
                        <td width="20%">Width</td>
                        <td width="20%">Length</td>
                        <td width="20%">Area</td>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td width="15%">
                            <select class="form-control" name="room[]">
                                <option value="1">Kitchen</option>
                                <option value="0">Hall</option>
                            </select>
                        </td>
                        <td width="15%">
                            <select class="form-control" name="floor[]">
                                <option value="1">Bedroom</option>
                                <option value="0">Hall</option>
                            </select>
                        </td>
                        <td width="20%">
                            <input type="text" name="width[]" id="width_1" class="form-control" onkeyup="getArea(this)"   required/>
                        </td>
                        <td width="20%">
                            <input type="text" name="length[]" id="length_1" class="form-control" onkeyup="getArea(this)" required  />
                        </td>
                        <td width="20%">
                            <input type="text" name="area[]" id="area_1" class="form-control" required  />
                        </td>
                        <td class="col-sm-2"><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>

                    </tr>
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="5" style="text-align: left;">
                            <div class="badge badge-add badge_fnt90"> <input type="button" class="add-row badge-add" id="addrow" value="Add More" />
                             <span class="glyph-icon iconsminds-add"></span></div>
                        </td>
                    </tr>
                    <tr>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
    <script>

        function getArea(arg) {
            var id = arg.getAttribute('id').split('_')[1];
            document.getElementById("area_"+id).value=document.getElementById("width_"+id).value*document.getElementById("length_"+id).value

          }

        $(document).ready(function () {
            var counter = 2;

            $("#addrow").on("click", function () {
                var newRow = $("<tr>");
                var cols = "";

                cols += '<td><select class="form-control" name="room[]' + counter + '"><option value="">Select</option>@if(isset($rooms)) @foreach($options as $option)<option value="{{$option->id}}">{{$option->value}}</option> @endforeach @endif</select></td>';
                cols += '<td><select class="form-control" name="floor[]' + counter + '"><option value="">Select</option>@if(isset($rooms)) @foreach($options as $option)<option value="{{$option->id}}">{{$option->value}}</option> @endforeach @endif</select></td>';
                cols += '<td><input type="text"  onkeyup="getArea(this)" class="form-control" name="width[]' + counter + '" id="width_' + counter + '"/></td>';
                cols += '<td><input type="text" onkeyup="getArea(this)"  class="form-control" name="length[]' + counter + '"id="length_' + counter + '"/></td>';
                cols += '<td><input type="text" class="form-control" name="area[]' + counter + '"id="area_' + counter + '"/></td>';
                cols += '<td><input type="button" class="ibtnDel btn btn-md btn-danger "  value="Delete"><i class="fa fa-trash"></i></td>';
                newRow.append(cols);
                $("table.order-list").append(newRow);
                counter++;
            });



            $(".order-list").on("click", ".ibtnDel", function (event) {
                $(this).closest("tr").remove();
                counter -= 1
            });






        });
    </script>


