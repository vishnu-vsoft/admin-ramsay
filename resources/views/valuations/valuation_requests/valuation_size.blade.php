@extends('layouts.app')

@section('page-title', __('Valuations'))
@section('page-heading', __('Create New Valuation'))

@section('breadcrumbs')
    <li class="breadcrumb-item">
        <a href="{{ route('roles.index') }}">  {{ __('Properties') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Create') }}
    </li>
@stop

<style>
    #map {
        height: 250px;
    }

    html {
        scroll-behavior: smooth;
    }
    .location-table{
        font-size: 12px;
    }
    .first-tr td{
          padding-left: 20px;
      }
    .data-tr td{
        padding-left: 20px;
    }
</style>
@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Valuations</h1>
        </div>
        <div class="col-md-6">
            <a href="{{ route('valuations') }}" class="btn btn-primary btn-rounded float-right">
                <i class="fas simple-icon-arrow-left-circle mr-2"></i>
                @lang('Back')
            </a>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>

    @include('partials.messages')

    <div class="row">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class=""><b>Size</b></h5><hr>

                                {!! Form::open(['id' => 'sizeForm','class'=>'property-form']) !!}
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="control-label">Room</label>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="control-label">Floor</label>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="control-label">Width</label>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="control-label">Length</label>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="control-label">Area</label>
                                            </div>
                                        </div>
                                        <div class="after-add-more">


                                            <?php $valuation_sizes_by_room=array(); ?>
                                            <!-- Room sizes will be placed here -->
                                                <?php $total=0 ?>
                                                @foreach($valuation_size as $key => $size)
                                                    <?php $valuation_sizes_by_room[$size->room_id.'_floor_'.$size->floor_id]=array('width'=>$size->width,'height'=>$size->length); ?>
                                                    <div class="row valuation_size_row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <select name="room[]" id="rooms"  class="form-control valuation_sizes_room">
                                                            @foreach($features_subgrp as $feature)
                                                                @if($feature->option_name=='Rooms' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                                                    <option value="{{$feature->id}}" @if($size->room_id==$feature->id) selected @endif>{{$feature->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <select name="floor[]"  id="floors"  class="form-control valuation_sizes_floor">
                                                            @foreach($features_subgrp as $feature)
                                                                @if($feature->option_name=='Floor' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                                                    <option value="{{$feature->id}}" @if($size->floor_id==$feature->id) selected @endif>{{$feature->name}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input maxlength="200" type="number" class="form-control valuation_sizes_width" required="true" id="width_{<?php echo $key ?>}" name="width[]" value="{{$size->width}}" />
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input maxlength="200" type="number" class="form-control valuation_sizes_height" required="true" name="length[]" id="height_{<?php echo $key ?>}" value="{{$size->length}}"/>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group">
                                                        <input maxlength="200"  type="text" class="form-control valuation_sizes_area"  id="area_{}"  value="{{$size->length * $size->width}}" name="area[]" readonly/>
                                                    </div>
                                                </div>
                                                        <input type="hidden" name="val_id" value="{{$valuation->id}}">

                                                        <input type="hidden" name="valuation_sizes[<?php echo $key  ?>][valuation_id]" value="{{$valuation->id}}">
                                                <div class="col-md-1">
                                                    <div class="mt-2">
                                                        <a class="remove-roomsize"><i class="fas simple-icon-trash" style="color:red;"></i></a>
                                                    </div>
                                                </div>
                                                    </div>
                                                @endforeach


                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group change">
                                                <label for="">&nbsp;</label><br/>
                                                <button type="button" class="btn btn-success add-more">+ Add More</button>
                                            </div>
                                        </div>


                    <button type="button" class="btn btn-primary mb-0 float-right save" id="size_save" >SAVE</button>
                    {!! Form::close() !!}
                                     </div>

                            </div>

                        </div>
    <div class="row">
        <div class="card mb-4">
            <div class="card-body" id="valuation-roomcount">
                <h5><b>ROOM COUNT</b></h5><hr>
                {!! Form::open(['id'=>'roomCountForm','route'=>'save-valuations-rooms-count','method' => 'POST','class'=>'property-form','style'=>'width:100%;']) !!}
                <table border="0.1" class="content location-table table-bordered" style="width:100%;">
                    <tr class="first-tr">
                        <td width="76px" height="50px;">LEVEL</td>
                        <td width="44px" style="padding-left: 20px;">BASEMENT</td>
                        <td width="44px" style="padding-left: 20px;">GROUND</td>
                        <td width="44px" style="padding-left: 20px;">FIRST</td>
                        <td width="44px" style="padding-left: 20px;">SECOND</td>
                        <td width="44px" style="padding-left: 20px;">THIRD</td>
                    </tr>
                    <tr class="data-tr">
                        <td>ENTRANCE</td>
                        <td><input type="text" class="form-control basement" name="basement_entrance" value="{{@count($sizes->Entrances_Basement)}}" readonly></td>
                        <td><input type="text" class="form-control ground" name="ground_entrance"   value="{{@count($sizes->Entrances_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_entrance"    value="{{@count($sizes->Entrances_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_entrance"  value="{{@count($sizes->Entrances_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_entrance" value="{{@count($sizes->Entrances_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>LIVING ROOM</td>
                        <td><input type="text" class="form-control basement" name="basement_living" value="{{@count($sizes->Living_Rooms_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_living" value="{{@count($sizes->Living_Rooms_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_living" value="{{@count($sizes->Living_Rooms_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_living" value="{{@count($sizes->Living_Rooms_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_living" value="{{@count($sizes->Living_Rooms_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>DINING ROOM</td>
                        <td><input type="text" class="form-control basement" name="basement_dining" value="{{@count($sizes->Dining_Rooms_Basement)}}" readonly></td>
                        <td><input type="text" class="form-control ground" name="ground_dining" value="{{@count($sizes->Dining_Rooms_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_dining" value="{{@count($sizes->Dining_Rooms_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_dining" value="{{@count($sizes->Dining_Rooms_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_dining" value="{{@count($sizes->Dining_Rooms_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>KITCHEN</td>
                        <td><input type="text" class="form-control basement" name="basement_kitchen" value="{{@count($sizes->Kitchens_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_kitchen" value="{{@count($sizes->Kitchens_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_kitchen" value="{{@count($sizes->Kitchens_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_kitchen" value="{{@count($sizes->Kitchens_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_kitchen" value="{{@count($sizes->Kitchens_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>FULL BATH</td>
                        <td><input type="text" class="form-control basement" name="basement_full_bath" value="{{@count($sizes->Bathroom___Full_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_full_bath"  value="{{@count($sizes->Bathroom___Full_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_full_bath"  value="{{@count($sizes->Bathroom___Full_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_full_bath"  value="{{@count($sizes->Bathroom___Full_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_full_bath"  value="{{@count($sizes->Bathroom___Full_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>PART BATH</td>
                        <td><input type="text" class="form-control basement" name="basement_part_bath" value="{{@count($sizes->Bathroom___Part_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_part_bath" value="{{@count($sizes->Bathroom___Part_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_part_bath" value="{{@count($sizes->Bathroom___Part_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_part_bath" value="{{@count($sizes->Bathroom___Part_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_part_bath" value="{{@count($sizes->Bathroom___Part_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>BEDROOM</td>
                        <td><input type="text" class="form-control basement" name="basement_bedroom" value="{{@count($sizes->Bedrooms_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_bedroom" value="{{@count($sizes->Bedrooms_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_bedroom" value="{{@count($sizes->Bedrooms_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_bedroom" value="{{@count($sizes->Bedrooms_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_bedroom" value="{{@count($sizes->Bedrooms_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>FAMILY ROOM</td>
                        <td><input type="text" class="form-control basement" name="basement_family" value="{{@count($sizes->Family_Rooms_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_family" value="{{@count($sizes->Family_Rooms_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_family" value="{{@count($sizes->Family_Rooms_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_family" value="{{@count($sizes->Family_Rooms_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_family" value="{{@count($sizes->Family_Rooms_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>LAUNDRY</td>
                        <td><input type="text" class="form-control basement" name="basement_laundry" value="{{@count($sizes->Laundry_Room_Basement)}}" readonly> </td>
                        <td><input type="text" class="form-control ground" name="ground_laundry" value="{{@count($sizes->Laundry_Room_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_laundry" value="{{@count($sizes->Laundry_Room_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_laundry" value="{{@count($sizes->Laundry_Room_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_laundry" value="{{@count($sizes->Laundry_Room_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>STUDY</td>
                        <td><input type="text" class="form-control basement" name="basement_study" value="{{@count($sizes->Study_Basement)}}" readonly></td>
                        <td><input type="text" class="form-control ground" name="ground_study" value="{{@count($sizes->Study_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_study" value="{{@count($sizes->Study_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_study" value="{{@count($sizes->Study_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_study" value="{{@count($sizes->Study_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>PATIOS</td>
                        <td><input type="text" class="form-control basement" name="basement_patios" value="{{@count($sizes->Patios_Basement)}}" readonly></td>
                        <td><input type="text" class="form-control ground" name="ground_patios" value="{{@count($sizes->Patios_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_patios" value="{{@count($sizes->Patios_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_patios" value="{{@count($sizes->Patios_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_patios" value="{{@count($sizes->Patios_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>GARAGES</td>
                        <td><input type="text" class="form-control basement" name="basement_garages" value="{{ @count($sizes->Garages_Basement)}}" readonly></td>
                        <td><input type="text" class="form-control ground" name="ground_garages" value="{{ @count($sizes->Garages_Ground_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control first" name="first_garages" value="{{ @count($sizes->Garages_First_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control second" name="second_garages" value="{{ @count($sizes->Garages_Second_Floor)}}" readonly></td>
                        <td><input type="text" class="form-control third" name="third_garages" value="{{ @count($sizes->Garages_Third_Floor)}}" readonly></td>
                    </tr>
                    <tr class="data-tr">
                        <td>TOTAL ROOMS</td>
                        <td><input type="text" class="form-control basement_total" name="basement_total" value="" readonly></td>
                        <td><input type="text" class="form-control ground_total" name="ground_total" value="" readonly></td>
                        <td><input type="text" class="form-control first_total" name="first_total" value="" readonly></td>
                        <td><input type="text" class="form-control  second_total" name="second_total" value="" readonly></td>
                        <td><input type="text" class="form-control third_total" name="third_total" value="" readonly></td>
                    </tr>
                    <input type="hidden" name="valuation_id" value="{{ $valuation->id }}">
                </table>
                <br>
                {{--<button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>--}}

                {!! Form::close() !!}

            </div>
        </div>
    </div>
    <div class="card mb-4" id="valuation-room">
        <div class="card-body">
            <h5 class=""><b>Room</b></h5><hr>
            <div class="row">
                {!! Form::open(['id' => 'roomForm','route'=>'save-valuations-rooms','method' => 'POST','class'=>'property-form','style'=>'width:100%']) !!}
                  <div class="table-responsive room_size_table">
                      <div class="col-md-12">
                          <table class="table table-bordered" id="room_size_table">
            <thead>
            <tr class="">
                <th width="76px" height="50px;"></th>
                <th width="76px" height="50px;">Basement</th>
                <th width="44px" style="padding-left: 20px;">Ground Floor	</th>
                <th width="44px" style="padding-left: 20px;">First Floor	</th>
                <th width="44px" style="padding-left: 20px;">Second Floor	</th>
                <th width="44px" style="padding-left: 20px;">Third Floor	</th>
                <th width="44px" style="padding-left: 20px;">Others</th>
                <th width="44px" style="padding-left: 20px;">Total</th>

            </tr>
            </thead>
           <tbody>
           <input type="hidden" name="valuation_id" value="{{$valuation->id}}">
           <tr>
               <td>Bedrooms</td>
               <td><input type="text" class="form-control first_base " name="" value="{{@array_sum($sizes->Bedrooms_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Bedrooms_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Bedrooms_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Bedrooms_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Bedrooms_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Bedrooms_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value=" {{@array_sum($sizes->Bedrooms_Basement) + @array_sum($sizes->Bedrooms_Ground_Floor) +@array_sum($sizes->Bedrooms_First_Floor) + @array_sum($sizes->Bedrooms_Second_Floor) + @array_sum($sizes->Bedrooms_Third_Floor) + @array_sum($sizes->Bedrooms_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Entrances</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Entrances_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Entrances_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Entrances_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Entrances_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Entrances_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Entrances_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Entrances_Basement) +@array_sum($sizes->Entrances_Ground_Floor)+@array_sum($sizes->Entrances_First_Floor) + @array_sum($sizes->Entrances_Second_Floor) + @array_sum($sizes->Entrances_Third_Floor) + @array_sum($sizes->Entrances_Others)}}" readonly></td>

           </tr>
           <tr>
               <td>Living Rooms	</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Living_Rooms_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Living_Rooms_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Living_Rooms_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Living_Rooms_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Living_Rooms_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Living_Rooms_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Living_Rooms_Basement) + @array_sum($sizes->Living_Rooms_Ground_Floor) + @array_sum($sizes->Living_Rooms_First_Floor) + @array_sum($sizes->Living_Rooms_Second_Floor) + @array_sum($sizes->Living_Rooms_Third_Floor) + @array_sum($sizes->Living_Rooms_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Dining Rooms		</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Dining_Rooms_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Dining_Rooms_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Dining_Rooms_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Dining_Rooms_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Dining_Rooms_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Dining_Rooms_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Dining_Rooms_Basement)  +@array_sum($sizes->Dining_Rooms_First_Floor) +  @array_sum($sizes->Dining_Rooms_Second_Floor) + @array_sum($sizes->Dining_Rooms_Third_Floor) +@array_sum($sizes->Dining_Rooms_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Kitchens	</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Kitchens_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Kitchens_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Kitchens_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Kitchens_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Kitchens_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Kitchens_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Kitchens_Basement) + @array_sum($sizes->Kitchens_Ground_Floor) + @array_sum($sizes->Kitchens_First_Floor) + @array_sum($sizes->Kitchens_Second_Floor) + @array_sum($sizes->Kitchens_Third_Floor) + @array_sum($sizes->Kitchens_Others)}}" readonly></td>

           </tr>
           <tr>
               <td>Bathroom - Full		</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Bathroom___Full_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Bathroom___Full_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Bathroom___Full_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Bathroom___Full_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Bathroom___Full_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Bathroom___Full_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Bathroom___Full_Basement) + @array_sum($sizes->Bathroom___Full_Ground_Floor) + @array_sum($sizes->Bathroom___Full_First_Floor) + @array_sum($sizes->Bathroom___Full_Second_Floor) + @array_sum($sizes->Bathroom___Full_Third_Floor) + @array_sum($sizes->Bathroom___Full_Others)}}" readonly></td>

           </tr>
           <tr>
               <td>Bathroom - Part	</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Bathroom___Part_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Bathroom___Part_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Bathroom___Part_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Bathroom___Part_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Bathroom___Part_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Bathroom___Part_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Bathroom___Part_Basement) + @array_sum($sizes->Bathroom___Part_Ground_Floor) + @array_sum($sizes->Bathroom___Part_First_Floor) + @array_sum($sizes->Bathroom___Part_Second_Floor) + @array_sum($sizes->Bathroom___Part_Third_Floor) + @array_sum($sizes->Bathroom___Part_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Family Rooms	</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Family_Rooms_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground " name=""   value="{{@array_sum($sizes->Family_Rooms_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Family_Rooms_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Family_Rooms_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Family_Rooms_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Family_Rooms_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Family_Rooms_Others) + @array_sum($sizes->Family_Rooms_Third_Floor) + @array_sum($sizes->Family_Rooms_Second_Floor) + @array_sum($sizes->Family_Rooms_First_Floor) + @array_sum($sizes->Family_Rooms_Ground_Floor) + @array_sum($sizes->Family_Rooms_Basement)}}" readonly></td>

           </tr>
           <tr>
               <td>Laundry Rooms</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Laundry_Room_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Laundry_Room_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Laundry_Room_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Laundry_Room_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Laundry_Room_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Laundry_Room_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Laundry_Room_Basement) + @array_sum($sizes->Laundry_Room_Ground_Floor) + @array_sum($sizes->Laundry_Room_First_Floor) + @array_sum($sizes->Laundry_Room_Second_Floor) + @array_sum($sizes->Laundry_Room_Third_Floor) +@array_sum($sizes->Laundry_Room_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Study</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Study_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Study_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Study_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Study_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Study_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Study_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" value="{{@array_sum($sizes->Study_Basement) + @array_sum($sizes->Study_Ground_Floor) + @array_sum($sizes->Study_First_Floor) + @array_sum($sizes->Study_Second_Floor) + @array_sum($sizes->Study_Third_Floor) +@array_sum($sizes->Study_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Patios</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Patios_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Patios_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Patios_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Patios_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Patios_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Patios_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" name="" id="patios_total" value="{{@array_sum($sizes->Patios_Basement) + @array_sum($sizes->Patios_Ground_Floor) + @array_sum($sizes->Patios_First_Floor) + @array_sum($sizes->Patios_Second_Floor) + @array_sum($sizes->Patios_Third_Floor) +@array_sum($sizes->Patios_Others) }}" readonly></td>

           </tr>
           <tr>
               <td>Garages</td>
               <td><input type="text" class="form-control first_base" name="" value="{{@array_sum($sizes->Garages_Basement)}}" readonly></td>
               <td><input type="text" class="form-control first_ground" name=""   value="{{@array_sum($sizes->Garages_Ground_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second" name=""    value="{{@array_sum($sizes->Garages_First_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_second_floor" name=""  value="{{@array_sum($sizes->Garages_Second_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_third" name="" value="{{@array_sum($sizes->Garages_Third_Floor)}}" readonly></td>
               <td><input type="text" class="form-control first_others" name="" value="{{@array_sum($sizes->Garages_Others)}}" readonly></td>
               <td><input type="text" class="form-control first_total_val" id="garages_total" name="" value="{{@array_sum($sizes->Garages_Basement) + @array_sum($sizes->Garages_Ground_Floor) + @array_sum($sizes->Garages_First_Floor) + @array_sum($sizes->Garages_Second_Floor) + @array_sum($sizes->Garages_Third_Floor) +@array_sum($sizes->Garages_Others) }}" readonly></td>

           </tr>
           <tr class="other-tr">
               <td><input type="text" class="form-control  other_first" name="other_room_1" value="{{@$custom_rooms[0]->other_room_1}}" ></td>
               <td><input type="text" class="form-control first_base other_first" name="other_room_1_basement" value="{{@$custom_rooms[0]->other_room_1_basement}}" ></td>
               <td><input type="text" class="form-control first_ground other_first" name="other_room_1_ground"   value="{{@$custom_rooms[0]->other_room_1_ground}}" ></td>
               <td><input type="text" class="form-control first_second other_first" name="other_room_1_first"    value="{{@$custom_rooms[0]->other_room_1_first}}" ></td>
               <td><input type="text" class="form-control first_second_floor other_first" name="other_room_1_second"  value="{{@$custom_rooms[0]->other_room_1_second}}" ></td>
               <td><input type="text" class="form-control first_third other_first" name="other_room_1_third" value="{{@$custom_rooms[0]->other_room_1_third}}" ></td>
               <td><input type="text" class="form-control first_others other_first" name="other_room_1_other" value="{{@$custom_rooms[0]->other_room_1_other}}" ></td>
               <td><input type="text" class="form-control first_total_val other_first_val_tot" name="" value=""></td>

           </tr>
           <tr class="other-tr">
               <td><input type="text" class="form-control  other_second" name="other_room_2" value="{{@$custom_rooms[0]->other_room_2}}" ></td>
               <td><input type="text" class="form-control first_base other_second" name="other_room_2_basement" value="{{@$custom_rooms[0]->other_room_2_basement}}"></td>
               <td><input type="text" class="form-control first_ground other_second" name="other_room_2_ground"   value="{{@$custom_rooms[0]->other_room_2_ground}}"></td>
               <td><input type="text" class="form-control first_second other_second" name="other_room_2_first"    value="{{@$custom_rooms[0]->other_room_2_first}}"></td>
               <td><input type="text" class="form-control first_second_floor other_second" name="other_room_2_second"  value="{{@$custom_rooms[0]->other_room_2_second}}" ></td>
               <td><input type="text" class="form-control first_third other_second" name="other_room_2_third" value="{{@$custom_rooms[0]->other_room_2_third}}" ></td>
               <td><input type="text" class="form-control first_others other_second" name="other_room_2_other" value="{{@$custom_rooms[0]->other_room_2_other}}" ></td>
               <td><input type="text" class="form-control first_total_val other_second_val_tot" name="" value=""></td>

           </tr>
           <tr class="other-tr">
               <td><input type="text" class="form-control  other_third" name="other_room_3" value="{{@$custom_rooms[0]->other_room_3}}" ></td>
               <td><input type="text" class="form-control first_base other_third" name="other_room_3_basement" value="{{@$custom_rooms[0]->other_room_3_basement}}"></td>
               <td><input type="text" class="form-control first_ground other_third" name="other_room_3_ground"   value="{{@$custom_rooms[0]->other_room_3_ground}}"></td>
               <td><input type="text" class="form-control first_second other_third" name="other_room_3_first"    value="{{@$custom_rooms[0]->other_room_3_first}}"></td>
               <td><input type="text" class="form-control first_second_floor other_third" name="other_room_3_second"  value="{{@$custom_rooms[0]->other_room_3_second}}" ></td>
               <td><input type="text" class="form-control first_third other_third" name="other_room_3_third" value="{{@$custom_rooms[0]->other_room_3_third}}" ></td>
               <td><input type="text" class="form-control first_others other_third" name="other_room_3_other" value="{{@$custom_rooms[0]->other_room_3_other}}" ></td>
               <td><input type="text" class="form-control first_total_val other_third_val_tot" name="" value=""></td>

           </tr>
           <tr>
               <td>Total Floor Areas:
                   Calculated from room sizes	</td>
               <td><input type="text" class="form-control first_base_total" name="" value="" readonly></td>
               <td><input type="text" class="form-control first_ground_total" name=""   value="" readonly></td>
               <td><input type="text" class="form-control first_first_total" name=""    value="" readonly></td>
               <td><input type="text" class="form-control first_second_total" name=""  value="" readonly></td>
               <td><input type="text" class="form-control first_third_total" name="" value="" readonly></td>
               <td><input type="text" class="form-control first_others_total" name="" value="" readonly></td>
               <td><input type="text" class="form-control first_total_total" name="" value="" readonly></td>

           </tr>
            </tbody>
        </table>
    </div>
                </div>
                <button type="submit" class="btn btn-primary mb-0 float-right save">SAVE</button>

                {!! Form::close() !!}

            </div>
        </div>
    </div>
    {{--<div class="card mb-4" id="valuation-room">--}}
        {{--<div class="card-body">--}}
            {{--<h5 class=""><b>Room</b></h5><hr>--}}
            {{--<div class="row">--}}
                {{--{!! Form::open(['id' => 'roomForm','route'=>'save-valuations-rooms','method' => 'POST','class'=>'property-form']) !!}--}}
                {{--<div class="table-responsive room_size_table" >--}}
                    {{--<div class="col-md-12">--}}
                        {{--<table class="table table-bordered" id="room_size_table">--}}
                            {{--<thead>--}}
                            {{--<tr>--}}
                                {{--<th>--}}
                                {{--@foreach($features_subgrp as $feature)--}}
                                    {{--@if($feature->option_name=='Floor' && $feature->type=='selectbox' && $feature->multiselect_integer==0)--}}
                                        {{--<th>{{$feature->name}}</th>--}}
                                        {{--@endif--}}
                                        {{--@endforeach--}}
                                        {{--</th>--}}
                                        {{--<th>Total</th>--}}
                            {{--</tr>--}}
                            {{--</thead>--}}
                            {{--<tbody>--}}
                            {{--<?php foreach($features_subgrp as $roomId=>$roomName): ?>--}}
                            {{--<?php if($roomName->option_name=='Rooms' && $roomName->type=='selectbox' && $roomName->multiselect_integer==0):?>--}}
                            {{--<tr>--}}
                                {{--<th><?php echo $roomName->name ?></th>--}}
                                {{--<?php foreach($features_subgrp as $floorId=>$floorName): ?>--}}
                                {{--<?php if($floorName->option_name=='Floor' && $floorName->type=='selectbox' && $floorName->multiselect_integer==0):?>--}}
                                {{--<td>--}}
                                    {{--{!! Form::text('room['.$roomName->id.'][floor]['.$floorName->id.']', null, ['readonly'=>true,'class' => 'form-control','id'=>'room_'.$roomName->id.'_floor_'.$floorName->id]) !!}--}}
                                {{--</td>--}}
                                {{--<?php endif ?>--}}
                                {{--<?php endforeach ?>--}}
                                {{--<td>{!! Form::text('room_area['.$roomId.']', null , ['readonly'=>true,'class' => 'form-control','id'=>'total_room_'.$roomId]) !!}</td>--}}
                            {{--</tr>--}}

                            {{--<?php endif ?>--}}
                            {{--<?php endforeach ?>--}}
                            {{--<?php--}}
                            {{--$counter=0;--}}
                            {{--foreach($valuation_customrooms as $room): ?>--}}
                            {{--<tr>--}}
                                {{--<th>--}}
                                    {{--{!! Form::text('custom_room['.$counter.'][name]', $room->name, ['class' => 'form-control','id'=>'room_custom'.$counter.'_name']) !!}--}}
                                {{--</th>--}}
                                {{--<?php--}}
                                {{--$floorCounter=0;--}}
                                {{--foreach($features_subgrp as $floorId=>$floorName): ?>--}}
                                {{--<?php if($floorName->option_name=='Floor' && $floorName->type=='selectbox' && $floorName->multiselect_integer==0):?>--}}
                                {{--<td>--}}
                                    {{--{!! Form::hidden('custom_room['.$counter.'][size]['.$floorCounter.'][floor_id]', $floorName->id, []) !!}--}}
                                    {{--{!! Form::number('room[custom'.$counter.'][size]['.$floorCounter.'][area]', ($room->roomsize[$floorCounter]->floor_id ?? '' == $floorId ? $room->roomsize[$floorCounter]->area ?? '' : null), ['class' => 'form-control'.$floorName->name,'id'=>'room_custom'.$counter.'_floor_'.$floorName->id]) !!}--}}
                                {{--</td>--}}
                                {{--<?php--}}
                                {{--$floorCounter++;--}}
                                {{--endif;--}}
                                {{--endforeach--}}
                                {{--?>--}}
                                {{--<td>{!! Form::text('room_area_custom['.$counter.']', null , ['readonly'=>true,'class' => 'form-control','id'=>'total_room_custom_'.$counter]) !!}</td>--}}
                            {{--</tr>--}}
                            {{--<?php--}}
                            {{--$counter++;--}}
                            {{--endforeach--}}
                            {{--?>--}}
                            {{--<?php--}}
                            {{--for($i=$counter; $i <= (3-$counter); $i++): ?>--}}
                            {{--<tr>--}}
                                {{--<th>--}}
                                    {{--{!! Form::text('custom_room['.$i.'][name]', null, ['class' => 'form-control','id'=>'room_custom'.$i.'_name']) !!}--}}
                                {{--</th>--}}
                                {{--<?php--}}
                                {{--$floorCounter=0;--}}
                                {{--foreach($features_subgrp as $floorId=>$floorName):--}}
                                {{--if($floorName->option_name=='Floor' && $floorName->type=='selectbox' && $floorName->multiselect_integer==0):?>--}}

                                {{--<td>--}}
                                    {{--{!! Form::hidden('custom_room['.$i.'][size]['.$floorCounter.'][floor_id]', $floorId, []) !!}--}}
                                    {{--{!! Form::number('room[custom'.$i.'][size]['.$floorCounter.'][area]', null, ['class' => 'form-control','id'=>'room_custom'.$i.'_floor_'.$floorId]) !!}--}}
                                {{--</td>--}}
                                {{--<?php--}}
                                {{--$floorCounter++;--}}
                                {{--endif;--}}
                                {{--endforeach--}}
                                {{--?>--}}
                                {{--<td>{!! Form::text('room_area_custom['.$i.']', null , ['readonly'=>true,'class' => 'form-control','id'=>'total_room_custom_'.$i]) !!}</td>--}}
                            {{--</tr>--}}
                            {{--<?php--}}
                            {{--endfor--}}
                            {{--?>--}}
                            {{--<tr>--}}
                                {{--<th>Total Floor Areas:<br>Calculated from room sizes</th>--}}
                                {{--<?php foreach($features_subgrp as $floorId=>$floorName):--}}
                                {{--if($floorName->option_name=='Floor' && $floorName->type=='selectbox' && $floorName->multiselect_integer==0):?>--}}
                                {{--<td>{!! Form::text('total_floor['.$floorId.']', null, ['readonly'=>true,'class' => 'form-control','id'=>'total_floor_'.$floorName->id]) !!}</td>--}}
                                {{--<?php endif; ?>--}}
                                {{--<?php endforeach; ?>--}}
                                {{--<td>{!! Form::text('total_area', null , ['readonly'=>true,'class' => 'form-control','id'=>'total_area']) !!}</td>--}}
                            {{--</tr>--}}
                            {{--<input type="hidden" name="valuation_id" value="{{$valuation->id}}">--}}
                            {{--</tbody>--}}
                        {{--</table>--}}
                    {{--</div>--}}
                {{--</div>--}}
                {{--<button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>--}}

                {{--{!! Form::close() !!}--}}

            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}
    <div class="card mb-4" id="valuation-market">
        {!! Form::open([ 'route'=>'save-valuations-market','method' => 'POST','class'=>'property-form','id'=>'form3','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Market</b>

                    </h5>
                    <hr>
                </div>

                <div class="form-group col-md-12">

                    <textarea type="text" class="form-control" name="adverse_influences_area" id="adverse_influences_area" rows="3" placeholder="Summary, including adverse influences in area">{{@$valuation_market->adverse_influences_area}}
</textarea>
                </div>
                <div class="form-group col-md-12">
                    <textarea type="text" class="form-control" name="market_conditions_trends" id="market_conditions_trends" rows="5" placeholder="Market Conditions and Trends">{{@$valuation_market->market_conditions_trends}}</textarea>
                </div>

                <div class="form-group col-md-12">
                    <textarea type="text" class="form-control" name="market_uncertainty" id="market_uncertainty" rows="3" placeholder="Market Uncertainty">{{@$valuation_market->market_uncertainty}}
</textarea>
                    <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

                </div>
            </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>
    <div class="card mb-4" id="valuation-cost">
        {!! Form::open([ 'route'=>'save-valuations-cost','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row cost-row">
                <input type="hidden" name="valuation_id" value="{{$valuation->id}}">
                <div class="col-md-12">
                    <h5 class=""><b>Cost</b>
                        &nbsp
                    </h5>
                    <hr>
                </div>
                <div class="form-group col-md-12">
                    <label for="name">@lang('Source of cost data')</label><br>
                    <div class="custom-control custom-radio" style="display: inline-block">
                        <input type="radio" id="customRadioManual" name="source" class="custom-control-input" value="manual"
                               @if(@$valuation_cost->source=='manual') checked @endif>
                        <label class="custom-control-label" for="customRadioManual">Manual</label>
                    </div>
                    <div class="custom-control custom-radio" style="display: inline-block">
                        <input type="radio" id="customRadioContractor" name="source" class="custom-control-input" value="contractor"  @if(@$valuation_cost->source=='contractor') checked  @endif>
                        <label class="custom-control-label" for="customRadioContractor">Contractor</label>
                    </div>
                    <div class="custom-control custom-radio" style="display: inline-block">
                        <input type="radio" id="customRadioOther" name="source" class="custom-control-input" value="other"   @if(@$valuation_cost->source=='other') checked @endif>
                        <label class="custom-control-label" for="customRadioOther">Other</label>
                    </div>
                </div>
                @if(@$land_area->land_site!='')
                    @for($i=0;$i<count(@$land_area->land_site);$i++)

                        <div class="row main-grp col-md-12">
                            <div class="form-group col-md-3">
                                <label for="name">@lang('Land Area Net')</label>
                                <input type="text" class="form-control land_net_area" name="net_land_area[]" id="net_land_area"  value="{{@$land_area->land_site[$i]->land_area}}" readonly>
                            </div>
                            <div class="col-md-1"><br><br><h6>@lang('Sqft')</h6></div>
                            <div class="form-group col-md-2">
                                <label for="name">@lang('Rate/sqft')</label>
                                <input type="number" class="form-control rate_sqft_land_area_net" name="rate_sqft_land_area_net[]" id="rate_sqft_land_area_net"  value="{{@($land_area->land_site[$i]->rate_sqft_land_area_net)}}">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name">@lang('Land Value BDS $')</label>
                                <input type="number" class="form-control  land_value" name="land_value[]" id="land_value" value="{{@$land_area->land_site[$i]->land_value}}" readonly>
                            </div>
                        </div>
                    @endfor
                    @elseif(@$land->land_site!='')
                    @for($i=0;$i<count(@$land->land_site);$i++)
                   <div class="row main-grp col-md-12">
                   <div class="form-group col-md-3">
                    <label for="name">@lang('Land Area Net')</label>
                    <input type="text" class="form-control land_net_area" name="net_land_area[]" id="net_land_area"  value="{{@$land->land_site[$i]->land_area_net}}" readonly>

                </div>
                <div class="col-md-1"><br><br><h6>@lang('Sqft')</h6></div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('Rate/sqft')</label>
                    <input type="number" class="form-control rate_sqft_land_area_net" name="rate_sqft_land_area_net[]" id="rate_sqft_land_area_net"  value="{{@$land->land_site[$i]->rate_sqft_land_area_net}}">
                </div>

                <div class="form-group col-md-6">
                    <label for="name">@lang('Land Value BDS $')</label>
                    <input type="number" class="form-control  land_value" name="land_value[]" id="land_value"  value="{{@$land->land_site[$i]->land_value}}" readonly>
                </div>

                </div>
                    @endfor
                @endif
                <div class="row  col-md-12">
                    <div class="form-group col-md-6">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name">@lang('Sub Total')</label>
                        <input type="number" class="form-control  sub_total" name="sub_total" id="sub_total"  value="{{@$valuation_cost->sub_total}}" readonly>

                    </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('Building')</label>
                    <input type="number" class="form-control" name="building_cost" id="building_cost"  value="{{@$valuation_cost->building}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <h6><b>@lang('Rate/sqft')</b></h6>
                    <input type="number" class="form-control" name="rate_sqft_building" id="rate_sqft_building"  value="{{@$valuation_cost->rate_sqft_building}}">
                </div>
                <div class="form-group col-md-3">
                    <h6><b>@lang('Cost New BSD$')</b></h6>
                    <input type="text" class="form-control" name="cost_new_BSD" id="cost_new_BSD"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <h6><b>@lang('Dep Cost New BSD$')</b></h6>
                    <input type="text" class="form-control" name="dep_cost_new_BSD" id="dep_cost_new_BSD"  value="" readonly>
                </div>

                <div class="form-group col-md-3">
                    <label for="name">@lang('Garages & Patios')</label>

                    <input type="number" class="form-control" name="garages" id="garages"  value="{{@$valuation_cost->garages}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_garages" id="rate_sqft_garages"  value="{{@$valuation_cost->rate_sqft_garages}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD1" id="cost_new_BSD1"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD1" id="dep_cost_new_BSD1"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('Basement')</label>

                    <input type="number" class="form-control" name="basement_cost" id="basement_cost"  value="{{@$valuation_cost->basement_cost}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_basement" id="rate_sqft_basement"  value="{{@$valuation_cost->rate_sqft_basement}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD2" id="cost_new_BSD2"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD2" id="dep_cost_new_BSD2"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('Other Extra 1')</label>
                    <input type="text" class="form-control numbers" name="other_extra_1" id="other_extra_1"  value="{{@$valuation_cost->other_extra_1}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_extra_1" id="rate_sqft_extra_1"  value="{{@$valuation_cost->rate_sqft_extra_1}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD3" id="cost_new_BSD3"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD3" id="dep_cost_new_BSD3"  value="" readonly>
                </div>

                <div class="form-group col-md-3">
                    <label for="name">@lang('Other Extra 2')</label>

                    <input type="text" class="form-control numbers" name="other_extra_2" id="other_extra_2"  value="{{@$valuation_cost->other_extra_2}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_extra_2" id="rate_sqft_extra_2"  value="{{@$valuation_cost->rate_sqft_extra_2}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD4" id="cost_new_BSD4"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD4" id="dep_cost_new_BSD4"  value="" readonly>
                </div>


                <div class="form-group col-md-3">
                    <label for="name">@lang('Other Extra 3')</label>

                    <input type="text" class="form-control numbers" name="other_extra_3" id="other_extra_3"  value="{{@$valuation_cost->other_extra_3}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_extra_3" id="rate_sqft_extra_3"  value="{{@$valuation_cost->rate_sqft_extra_3}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD5" id="cost_new_BSD5"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD5" id="dep_cost_new_BSD5"  value="" readonly>
                </div>

                <div class="form-group col-md-3">
                    <label for="name">@lang('Other Extra 4')</label>

                    <input type="text" class="form-control numbers" name="other_extra_4" id="other_extra_4"  value="{{@$valuation_cost->other_extra_4}}">
                </div>
                <div class="col-md-1">
                    <br><br>
                    <h6>@lang('Sqft')</h6>
                </div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="number" class="form-control" name="rate_sqft_extra_4" id="rate_sqft_extra_4"  value="{{@$valuation_cost->rate_sqft_extra_4}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="cost_new_BSD6" id="cost_new_BSD6"  value="" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control" name="dep_cost_new_BSD6" id="dep_cost_new_BSD6"  value="" readonly>
                </div>
                <div class="form-group col-md-3"></div>
                <div class="form-group col-md-3"></div>
                <div class="form-group col-md-3">
                    <h6 style="text-align: center"><b>@lang('Total Replacement Cost')</b></h6>
                    <input type="text" class="form-control numbers" name="total_replacement_cost" id="total_replacement_cost"  value="" readonly>
                </div>
                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                    <label for="name">@lang('Less Accrued Depreciation @')</label>
                    <input type="number" class="form-control numbers" name="less_accrued_depreciation" id="less_accrued_depreciation" placeholder="" value="{{@$valuation_cost->less_accrued_depreciation}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="less_accrued_depreciation_total" id="less_accrued_depreciation_total"  value="" readonly>
                </div>

                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                    <br><br>
                    <label for="name">@lang('Depreciated value building only')</label>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="depreciated_value_building_only" id="depreciated_value_building_only"  value="" readonly>
                </div>

                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                    <br><br>
                    <label for="name">@lang('Improvements')</label>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="improvements" id="improvements"  value="{{@$valuation_cost->improvements}}">
                </div>
                    <div class="form-group col-md-4"></div>
                    <div class="form-group col-md-2">
                        <br><br>
                        <label for="name">@lang('Sub Total(Improvements+Depreciated Building)')</label>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="name">@lang('&nbsp;')</label>
                        <input type="text" class="form-control numbers" name="subimprove" id="subimprove"  value="" readonly>
                    </div>
                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                    <br><br>
                    <label for="name">@lang('Indicated Value(Land + Building)')</label>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="indicated_value" id="indicated_value"  value="{{@$valuation_cost->indicated_value}}" readonly>
                </div>
                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                            <label for="name">@lang('Professional Fees %')</label>
                            <input type="number" class="form-control numbers" name="professional_fees" id="professional_fees" placeholder="" value="{{@$valuation_cost->professional_fees}}">
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="professional_fees_total" id="professional_fees_total"  value="{{@$valuation_cost->professional_fees_total}}" readonly>
                </div>
                <div class="form-group col-md-4"></div>
                <div class="form-group col-md-2">
                    <br><br>
                    <label for="name">@lang('Total Indicated Value')</label>
                </div>
                <div class="form-group col-md-3">
                    <label for="name">@lang('&nbsp;')</label>
                    <input type="text" class="form-control numbers" name="total_indicated_value" id="total_indicated_value"  value="" readonly>
                </div>
            </div>
            </div>
            <input type="checkbox" value="1" name="show_in_pdf_cost" @if(@$valuation_cost->show_in_pdf_cost==1) checked @endif> <b> SHOW IN VALUATION PDF </b>

            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>
    <div class="card mb-4" id="valuation-income">
        {!! Form::open([ 'route'=> 'save-valuations-income','method' => 'POST','class'=>'property-form','id'=>'form1','enctype'=>'multipart/form-data']) !!}
        <div class="card-body" id="customer-details">
            <div class="row">
                <div class="col-md-12">
                    <h5 class=""><b>Income</b>
                        &nbsp
                    </h5>
                    <hr>
                </div>

                <div class="form-group col-md-4">
                    <label for="name">@lang('Monthly Rent')</label>

                    <input type="text" class="form-control numbers" name="monthly_rent" id="monthly_rent"  value="{{@$valuation_income->monthly_rent}}" placeholder="">
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Gross Annual')</label>
                    <input type="text" class="form-control numbers" name="gross_annual" id="gross_annual"  value="{{@$valuation_income->gross_annual}}" readonly>
                </div>

                <div class="form-group col-md-4">
                    <label for="name">@lang('Less Vacancy Allowance(%)')</label>
                    <input type="number" class="form-control numbers" name="less_vacancy_allowance" id="less_vacancy_allowance"  value="{{@$valuation_income->less_vacancy_allowance}}">
                </div>

                <div class="form-group col-md-12">
                    <h6><b>Effective Gross</b></h6>
                    <input type="text" class="form-control numbers" name="effective_gross" id="effective_gross"  value="{{@$valuation_income->effective_gross ?? 0}}" readonly>
                </div>
                <div class="form-group col-md-6">
                    <label for="name">@lang('Total Annual Land Tax')</label>
                    <input type="text" class="form-control numbers" name="total_annual_land_tax" id="total_annual_land_tax"  value="{{@$valuation_income->total_annual_land_tax}}">
            </div>
                <div class="form-group col-md-6">
                    <label for="name">@lang('Replacement Reserve')</label>
                    <input type="text" class="form-control numbers" name="replacement_reserve" id="replacement_reserve"  value="{{@$valuation_income->replacement_reserve}}">
                </div>
                <div class="form-group col-md-6">
                    <label for="name">@lang('Insurance')</label>
                    <input type="text" class="form-control numbers" name="insurance" id="insurance"  value="{{@$valuation_income->insurance}}">
                </div>
                <div class="form-group col-md-6">
                    <label for="name">@lang('Utilities')</label>
                    <input type="text" class="form-control numbers" name="utilities" id="utilities"  value="{{@$valuation_income->utilities}}">
                    <input type="hidden" name="valuation_id" value="{{$valuation->id}}">

                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Maintenance')</label>
                    <input type="text" class="form-control numbers" name="maintenance" id="maintenance"  value="{{@$valuation_income->maintenance}}">
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Facility Manangement')</label>
                    <input type="text" class="form-control numbers" name="facility_management" id="facility_management"  value="{{@$valuation_income->facility_management}}">
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Other Expenses')</label>
                    <input type="text" class="form-control numbers" name="other_expenses" id="other_expenses"  value="{{@$valuation_income->other_expenses}}">
                </div>
                <div class="form-group col-md-12">
                    <h6><b>Total Expenses</b></h6>
                    <input type="text" class="form-control numbers" name="total_expenses" id="total_expenses"  value="{{@$valuation_income->total_expenses }}" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Net Before Despreciation')</label>
                    <input type="text" class="form-control numbers" name="net_before_despreciation" id="net_before_despreciation"  value="{{@$valuation_income->net_before_despreciation}}" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Capitalization Rate')</label>
                    <input type="text" class="form-control numbers" name="capitalization_rate" id="capitalization_rate"  value="{{@$valuation_income->capitalization_rate}}">
                </div>
                <div class="form-group col-md-4">
                    <label for="name">@lang('Capitalization Value')</label>
                    <input type="text" data-currency class="form-control numbers" name="capitalization_value" id="capitalization_value"  value="{{@$valuation_income->capitalization_value}}" readonly>
                </div>
                <div class="form-group col-md-12">
                    <textarea  class="form-control" name="comment_income_approach" id="comment_income_approach" placeholder="Comments on Income Approach" rows="4">{{@$valuation_income->comment_income_approach}}</textarea>
                </div>
                <input type="checkbox" value="1" name="show_in_pdf_income" @if(@$valuation_income->show_in_pdf_income==1) checked @endif> <b> SHOW IN VALUATION PDF </b>

            </div>
            <button type="submit" class="btn btn-primary mb-0 float-right save" >SAVE</button>
        </div>
        {!! Form::close() !!}
    </div>
    <a href="/valuations/{{$valuation->id}}/detailsmodify" type="submit" class="btn btn-primary mt-5">
        {{ __( 'Previous') }}
    </a>
    <a href="/valuations/{{$valuation->id}}/modify/comparable/land" type="submit" class="btn btn-success mt-5">
        {{ __( 'Save & Next') }}
    </a>
    <script id="room_sizes_template" type="text/template">
        <div class="row valuation_size_row">
            <div class="col-md-3">
                <div class="form-group">
                    <select name="room[]" id="rooms"  class="form-control valuation_sizes_room">
                        @foreach($features_subgrp as $feature)
                            @if($feature->option_name=='Rooms' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                <option value="{{$feature->id}}">{{$feature->name}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <select name="floor[]"  id="floors" placeholder="Floor" class="form-control valuation_sizes_floor">
                        @foreach($features_subgrp as $feature)
                            @if($feature->option_name=='Floor' && $feature->type=='selectbox' && $feature->multiselect_integer==0)
                                <option value="{{$feature->id}}">{{$feature->name}}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input maxlength="200" type="number" class="form-control valuation_sizes_width" id="width_{COUNTER}" name="width[]" required="true"/>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input maxlength="200" type="number" class="form-control valuation_sizes_height"  name="length[]" id="valuation_sizes[{COUNTER}][length]" required="true"/>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <input maxlength="200" type="text" class="form-control valuation_sizes_area"  name="area[]" id="area_{COUNTER}" readonly/>
                </div>
            </div>
            <div class="col-md-1">
                <div class="mt-2">
                    <a class="remove-roomsize"><i class="fas simple-icon-trash" style="color:red;"></i></a>
                </div>
            </div>
            <input type="hidden" name="val_id" value="{{$valuation->id}}">

            <input type="hidden" name="valuation_sizes[{COUNTER}][valuation_id]" value="{{$valuation->id}}">
        </div>
        <div class="property_size_room">

        </div>
    </script>
@stop

@section('scripts')
    <script>

        $(document).ready(function(){

            var subimp = (parseInt($('#depreciated_value_building_only').val().replace(/[^0-9\.]/g, ''))) + (parseInt($('#improvements').val().replace(/[^0-9\.]/g, '')));
            if(!(isNaN(subimp)))
            {
                $('#subimprove').val(subimp.toLocaleString());

            }else if($('#depreciated_value_building_only').val()!=''){
                $('#subimprove').val($('#depreciated_value_building_only').val());
            }else{
                $('#subimprove').val($('#improvements').val());
            }
            if($('#professional_fees_total').val() != ''){
                var tot = (parseInt($('#indicated_value').val().replace(/[^0-9\.]/g, ''))) + (parseInt($('#professional_fees_total').val().replace(/[^0-9\.]/g, '')));
                if(!(isNaN(tot)))
                {
                    $('#total_indicated_value').val(tot.toLocaleString());
                }
            }

            //  total_expenses=$("#total_expenses").val().replace(/[^0-9\.]/g, '');
            //   net_before_despreciation=$("#net_before_despreciation").val().replace(/[^0-9\.]/g, '');
            //  capitalization_value=$("#capitalization_value").val().replace(/[^0-9\.]/g, '');
            //  alert(total_expenses)
            // if(isNaN(total_expenses)){
            //     $("#total_expenses").val(0);
            // }
            // if(isNaN(net_before_despreciation)){
            //     $("#net_before_despreciation").val(0);
            // }
            // if(isNaN(capitalization_value)){
            //     $("#capitalization_value").val(0);
            // }

                replaceWithCommas();
                $('body').addClass('sub-hidden')
            //$("#size_save").trigger('click');
            sizeCalculate();
        });

        totalRoomSizeRows=<?php echo count($valuationSize) ? count($valuationSize) : -1 ?>;
        {{--valuationSizes=<?php echo count($valuation_sizes_by_room) ? json_encode($valuation_sizes_by_room) : '{}'; ?>--}}
        function replaceWithCommas()
        {
            $(".numbers").each(function()
            {
                $(this).val($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
                console.log($(this).val().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"))

            });
        }
        function replacewithCurrencyFormat(x) {
            if(x == ''){return '';}
            x = x.replace(/[^0-9\.]/g, '');
            x = parseFloat(x).toFixed(2);
            var parts = x.replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
            if(parts != "NaN"){
                return parts;
            }
        }

        function ApplyCurrencyFormat() {
            $("[data-currency]").each(function(){
                $(this).val(replacewithCurrencyFormat($(this).val()));
            });
        }

        function RemoveCurrencyFormat() {
            $("[data-currency]").each(function(){
                $(this).val($(this).val().replace(/[^0-9\.]/g, ''));
            });
        }
        totalRoomSizeRows =totalRoomSizeRows || -1;
        $("body").on("click",".add-more",function(){
            totalRoomSizeRows+=1;
            var template = $('#room_sizes_template').html();
            template = template.replace(/{COUNTER}/g,totalRoomSizeRows)
            $('.after-add-more').append(template);

        });
        $("body").on("click",".remove-roomsize",function(){
            $(this).closest(".row").remove();
        });
        $(document).on('change', '.valuation_sizes_width,.valuation_sizes_height', function(){
            var valuation_row=$(this).closest('.valuation_size_row');
            valuation_row.find('.valuation_sizes_area').val((valuation_row.find('.valuation_sizes_width').val() * valuation_row.find('.valuation_sizes_height').val()).toFixed(2));
            var room_size_table = $(".room_size_table").html();
            localStorage.setItem('room_size_table', room_size_table);
        });
        $(document).on('ajaxStart', function (e) {
            $.blockUI({ message: '<p style="padding-top:15px;font-size:15px">Please wait <i class="fas iconsminds-arrow-around"></i></p>' });
        });
        $(document).on('ajaxComplete', function (e) {
            $.unblockUI();
        });
        var room_size_table = localStorage.getItem('room_size_table');

//console.log(room_size_table);


        /* jquery code for income tab */
        var annualGross; var montlyRend;
        $('#monthly_rent').on('change', function(){
            montlyRend = $('#monthly_rent').val().replace(/[^0-9\.]/g, '');
            if(montlyRend != null){
                annualGross = montlyRend*12;
                $('#gross_annual').val(annualGross.toLocaleString());
                replaceWithCommas();
            }
            if($('#less_vacancy_allowance').length){
                var lessVanency = $('#less_vacancy_allowance').val().replace(/[^0-9\.]/g, '');
                if(lessVanency != null){
                    var afterDiscount = annualGross * (lessVanency/100);
                    $('#effective_gross').val((annualGross - afterDiscount).toLocaleString());
                }
                replaceWithCommas();
            }
        });
        $('#less_vacancy_allowance').on('change', function(){
            var lessVanency = $('#less_vacancy_allowance').val().replace(/[^0-9\.]/g, '');
            if(lessVanency != null){
                var afterDiscount = ($('#gross_annual').val()).replace(/[^0-9\.]/g, '') * (lessVanency/100);
                $('#effective_gross').val((($('#gross_annual').val().replace(/[^0-9\.]/g, '')) - afterDiscount).toLocaleString());
            }
            replaceWithCommas();
        });
        var effectiveGross;
        if($('#less_vacancy_allowance')){
            var lessVanency = $('#less_vacancy_allowance').val().replace(/[^0-9\.]/g, '');
            var afterDiscount = ($('#gross_annual').val().replace(/[^0-9\.]/g, '')) * (lessVanency/100);
            effectiveGross =  $('#gross_annual').val().replace(/[^0-9\.]/g, '') - afterDiscount;
            $('#effective_gross').val(effectiveGross.toLocaleString());
            replaceWithCommas();
        }



        $('#total_annual_land_tax,#replacement_reserve,#insurance,#utilities,#maintenance,#facility_management,#effective_gross,#monthly_rent,#less_vacancy_allowance,#other_expenses').on('change',function(){
            var annualLandTax = $('#total_annual_land_tax').val() ? $('#total_annual_land_tax').val().replace(/[^0-9\.]/g, '') : 0;
            var replacementReserve = $('#replacement_reserve').val() ? $('#replacement_reserve').val().replace(/[^0-9\.]/g, '') : 0;
            var insurance = $('#insurance').val() ? $('#insurance').val().replace(/[^0-9\.]/g, '') : 0;
            var utilities = $('#utilities').val() ? $('#utilities').val().replace(/[^0-9\.]/g, '') : 0;
            var maintenance = $('#maintenance').val() ? $('#maintenance').val().replace(/[^0-9\.]/g, '') : 0;
            var facilityManagement =$('#facility_management').val() ? $('#facility_management').val().replace(/[^0-9\.]/g, '') : 0;
            var others =$('#other_expenses').val() ? $('#other_expenses').val().replace(/[^0-9\.]/g, '') : 0;

            var totalExpensive = parseInt(annualLandTax) + parseInt(replacementReserve) + parseInt(insurance) + parseInt(utilities) + parseInt(maintenance) + parseInt(facilityManagement) + parseInt(others);
             $('#total_expenses').val(totalExpensive.toLocaleString());
            $('#net_before_despreciation').val(($('#effective_gross').val().replace(/[^0-9\.]/g, '') - totalExpensive).toFixed(2).toLocaleString());

                var getRate = $('#capitalization_rate').val().replace(/[^0-9\.]/g, '');
            if(getRate > 0) {
                //alert(getRate)
                // console.log(getRate);
                var value = (100 / getRate).toFixed(2);
                var netvalue = $('#net_before_despreciation').val().replace(/[^0-9\.]/g, '') * value;

                $('#capitalization_value').val(netvalue.toLocaleString());
            }else
            {
                $('#capitalization_value').val(0);
            }
            replaceWithCommas();
        });
        // console.log($('#total_annual_land_tax').length);
        if($('#total_annual_land_tax').length ||$('#replacement_reserve').length || $('#insurance').length || $('#utilities').length || $('#maintenance').length || $('#facility_management').length || $('#other_expenses').length){
            var annualLandTax = $('#total_annual_land_tax').val() ? $('#total_annual_land_tax').val().replace(/[^0-9\.]/g, '') : 0;
            var replacementReserve = $('#replacement_reserve').val() ? $('#replacement_reserve').val().replace(/[^0-9\.]/g, '') : 0;
            var insurance = $('#insurance').val() ? $('#insurance').val().replace(/[^0-9\.]/g, '') : 0;
            var utilities = $('#utilities').val() ? $('#utilities').val().replace(/[^0-9\.]/g, '') : 0;
            var maintenance = $('#maintenance').val() ? $('#maintenance').val().replace(/[^0-9\.]/g, '') : 0;
            var facilityManagement = $('#facility_management').val() ? $('#facility_management').val().replace(/[^0-9\.]/g, '') : 0;
            var others = $('#other_expenses').val() ? $('#other_expenses').val().replace(/[^0-9\.]/g, '') : 0;

            var totalExpensive = parseInt(annualLandTax) + parseInt(replacementReserve) + parseInt(insurance) + parseInt(utilities) + parseInt(maintenance) + parseInt(facilityManagement) + parseInt(others);
            $('#total_expenses').val(totalExpensive.toLocaleString());
            $('#net_before_despreciation').val(($('#effective_gross').val().replace(/[^0-9\.]/g, '') - totalExpensive).toFixed(2).toLocaleString());
            var getRate = $('#capitalization_rate').val().replace(/[^0-9\.]/g, '');
            if(getRate > 0)
            {
            var value =  (100/getRate).toFixed(2);
            // console.log($('#net_before_despreciation').val() );
            var netvalue  = $('#net_before_despreciation').val().replace(/[^0-9\.]/g, '') * value;
            $('#capitalization_value').val(netvalue.toLocaleString());
            localStorage.setItem('captitalizationValue',netvalue);
            }else
            {
                $('#capitalization_value').val(0);
            }
            replaceWithCommas();
        }

        $('#capitalization_rate').on('change', function(){
            var getRate = $('#capitalization_rate').val().replace(/[^0-9\.]/g, '');
                var value = (100 / getRate).toFixed(2);
                // console.log($('#net_before_despreciation').val() );
               // alert($('#net_before_despreciation').val().replace(/[^0-9\.]/g, ''))
                var netvalue = $('#net_before_despreciation').val().replace(/[^0-9\.]/g, '') * value;
                $('#capitalization_value').val(netvalue.toLocaleString());

            replaceWithCommas();
        });
        /* End */



        /* jquery code for cost tab */

        // if('#net_land_area' != null && '#rate_sqft_land_area_net' != null ){
        //     var totalLandValue1 = $('#net_land_area').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_land_area_net').val().replace(/[^0-9\.]/g, '');
        //     localStorage.setItem("net_land",totalLandValue1);
        //     $('#land_value').val(totalLandValue1.toLocaleString());
        //     replaceWithCommas();
        // }
        // $('#net_land_area,#rate_sqft_land_area_net').on('change',function(){
        //     var totalLandValue1 = $('#net_land_area').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_land_area_net').val().replace(/[^0-9\.]/g, '');
        //     localStorage.setItem("net_land_on_change",totalLandValue1);
        //     $('#land_value').val(totalLandValue1.toLocaleString());
        //     replaceWithCommas();
        // });


        if('#rate_sqft_building' != null ){
            var totalLandValue2 = localStorage.getItem("building_cost")*$('#rate_sqft_building').val();
            $('#cost_new_BSD').val(totalLandValue2.toLocaleString());
            replaceWithCommas();
        }
        $('#building_cost,#rate_sqft_building').on('change',function(){
            var totalLandValue2 = $('#building_cost').val()*$('#rate_sqft_building').val();
            $('#cost_new_BSD').val(totalLandValue2.toLocaleString());
            replaceWithCommas();
        });


        if('#garages' != null && '#rate_sqft_garages' != null ){
            var totalLandValue3 = $('#garages').val()*$('#rate_sqft_garages').val();
            $('#cost_new_BSD1').val(totalLandValue3.toLocaleString());
            replaceWithCommas();

        }
        $('#garages,#rate_sqft_garages').on('change',function(){
            var totalLandValue3 = $('#garages').val()*$('#rate_sqft_garages').val();
            $('#cost_new_BSD1').val(totalLandValue3.toLocaleString());
            replaceWithCommas();
        });

        if('#basement_cost' != null && '#rate_sqft_basement' != null ){
            var totalLandValue4 = $('#basement_cost').val()*$('#rate_sqft_basement').val();
            $('#cost_new_BSD2').val(totalLandValue4.toLocaleString());
            replaceWithCommas();

        }
        $('#basement_cost,#rate_sqft_basement').on('change',function(){
            console.log($('#basement_cost').val());
            var totalLandValue4 = $('#basement_cost').val()*$('#rate_sqft_basement').val();
            $('#cost_new_BSD2').val(totalLandValue4.toLocaleString());
            replaceWithCommas();
        });


        if('#other_extra_1' != null && '#rate_sqft_extra_1' != null ){
            var totalLandValue5 = $('#other_extra_1').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_1').val();
            $('#cost_new_BSD3').val(totalLandValue5.toLocaleString());
            replaceWithCommas();

        }
        $('#other_extra_1,#rate_sqft_extra_1').on('change',function(){

            var totalLandValue5= $('#other_extra_1').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_1').val();
            $('#cost_new_BSD3').val(totalLandValue5.toLocaleString());
            replaceWithCommas();
        });


        if('#other_extra_2' != null && '#rate_sqft_extra_2' != null ){
            var totalLandValue6 = $('#other_extra_2').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_2').val();
            $('#cost_new_BSD4').val(totalLandValue6.toLocaleString());
            replaceWithCommas();

        }
        $('#other_extra_2,#rate_sqft_extra_2').on('change',function(){
            var totalLandValue6 = $('#other_extra_2').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_2').val();
            $('#cost_new_BSD4').val(totalLandValue6.toLocaleString());
            replaceWithCommas();
        });


        if('#other_extra_3' != null && '#rate_sqft_extra_3' != null ){
            var totalLandValue7 = $('#other_extra_3').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_3').val();
            $('#cost_new_BSD5').val(totalLandValue7.toLocaleString());
            replaceWithCommas();

        }
        $('#other_extra_3,#rate_sqft_extra_3').on('change',function(){
            var totalLandValue7 = $('#other_extra_3').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_3').val();
            $('#cost_new_BSD5').val(totalLandValue7.toLocaleString());
            replaceWithCommas();
        });


        if('#other_extra_4' != null && '#rate_sqft_extra_4' != null ){
            var totalLandValue8 = $('#other_extra_4').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_4').val();
            $('#cost_new_BSD6').val(totalLandValue8.toLocaleString());
            replaceWithCommas();

        }
        $('#other_extra_4,#rate_sqft_extra_4').on('change',function(){
            var totalLandValue8 = $('#other_extra_4').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_4').val();
            $('#cost_new_BSD6').val(totalLandValue8.toLocaleString());
            replaceWithCommas();
        });
        var totalReplacementCost = 0;
        if('#cost_new_BSD' != null || '#cost_new_BSD1' != null || '#cost_new_BSD3' != null ||'#cost_new_BSD4' != null ||'#cost_new_BSD5' != null ||'#cost_new_BSD6' != null){
            totalReplacementCost = totalLandValue2+totalLandValue3+totalLandValue4+totalLandValue5+totalLandValue6+totalLandValue7+totalLandValue8;
            $('#total_replacement_cost').val((totalReplacementCost.toFixed(2)).toLocaleString());
            replaceWithCommas();
        }
        var val=0; var prcntVal=0; var total=0; var professional_fees=0; var prcntValprofessional=0;var total_indicated_value =0;
        if($('#professional_fees').length){
            val = $('#professional_fees').val();
            subTota = $('#subimprove').val().replace(/[^0-9\.]/g, '');
            prcntValprofessional=  subTota*(val/100);
            if(prcntValprofessional!=0){
                $('#professional_fees_total').val((prcntValprofessional.toFixed(2)).toLocaleString());
                replaceWithCommas();
            }

        }
        if($('#less_accrued_depreciation').length){
            val = $('#less_accrued_depreciation').val();
            improvements = $('#improvements').val().replace(/[^0-9\.]/g, '') || 0;
            $('#total_replacement_cost').val($('#total_replacement_cost').val().replace(/[^0-9\.]/g, ''));
            total_replacement_cost = $('#total_replacement_cost').val();
            $('#total_replacement_cost').val($('#total_replacement_cost').val().toLocaleString());
            prcntVal = total_replacement_cost*(val/100);
            total = total_replacement_cost - Math.abs(prcntVal);
            $('#less_accrued_depreciation_total').val((prcntVal.toFixed(2)).toLocaleString());
            $('#depreciated_value_building_only').val((total.toFixed(2)).toLocaleString());
            $('#indicated_value').val((parseFloat(improvements)+parseFloat($('#sub_total').val() || 0)+parseFloat(total.toFixed(2))).toLocaleString());
            professional_fees = $('#professional_fees').val().replace(/[^0-9\.]/g, '');
            subTota = $('#subimprove').val().replace(/[^0-9\.]/g, '');
            prcntValprofessional = subTota*(professional_fees/100);
            total_indicated_value = (parseFloat(prcntValprofessional))+(parseFloat($('#indicated_value').val().replace(/[^0-9\.]/g, '')));
            $('#total_indicated_value').val(total_indicated_value.toLocaleString());
            localStorage.setItem('indicated_value', parseFloat($('#sub_total').val() || 0)+parseFloat(improvements)+parseFloat(total.toFixed(2)));
            replaceWithCommas();
        }
        $('#less_accrued_depreciation,#improvements,#professional_fees').on('change', function(){
            val = $('#less_accrued_depreciation').val();
            professional_fees = $('#professional_fees').val();
            $('#total_replacement_cost').val($('#total_replacement_cost').val().replace(/[^0-9\.]/g, ''));
            improvements = $('#improvements').val().replace(/[^0-9\.]/g, '') || 0;
            total_replacement_cost = $('#total_replacement_cost').val();
            $('#total_replacement_cost').val(($('#total_replacement_cost').val().toLocaleString()));
            prcntVal = total_replacement_cost*(val/100);
            subTota = $('#subimprove').val().replace(/[^0-9\.]/g, '');
            prcntValprofessional = subTota*(professional_fees/100);
            total = total_replacement_cost - Math.abs(prcntVal);
            $('#less_accrued_depreciation_total').val((prcntVal.toFixed(2)).toLocaleString());
            $('#professional_fees_total').val((prcntValprofessional.toFixed(2)).toLocaleString());
            console.log((prcntVal.toFixed(2)).toLocaleString())
            $('#depreciated_value_building_only').val((total.toFixed(2)).toLocaleString());
            // $('#indicated_value').val(parseFloat(localStorage.getItem("net_land"))+parseFloat(total.toFixed(2)));
            $('#indicated_value').val((parseFloat($('#sub_total').val() || 0)+parseFloat(improvements)+parseFloat(total.toFixed(2))).toLocaleString());
            total_indicated_value = (parseFloat(prcntValprofessional))+(parseFloat($('#indicated_value').val().replace(/[^0-9\.]/g, '')));
            $('#total_indicated_value').val(total_indicated_value.toLocaleString());
            subImpov = (parseFloat(improvements))+parseFloat($('#depreciated_value_building_only').val().replace(/[^0-9\.]/g, ''));
            $('#subimprove').val(subImpov.toLocaleString());
            localStorage.setItem('indicated_value', parseFloat($('#sub_total').val() || 0)+parseFloat(improvements)+parseFloat(total.toFixed(2)));


            replaceWithCommas();
        })
        $('#rate_sqft_building,#garages,#rate_sqft_garages,#basement_cost,#rate_sqft_basement,#other_extra_1,#rate_sqft_extra_1,#other_extra_2,#rate_sqft_extra_2,#other_extra_3,#rate_sqft_extra_3,#other_extra_4,#rate_sqft_extra_4').on('change',function(){
            var totalReplacementCost1 = $('#building_cost').val()*$('#rate_sqft_building').val()+$('#garages').val()*$('#rate_sqft_garages').val()+$('#basement_cost').val()*$('#rate_sqft_basement').val()+$('#other_extra_1').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_1').val()+$('#other_extra_2').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_2').val()+$('#other_extra_3').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_3').val()+$('#other_extra_4').val().replace(/[^0-9\.]/g, '')*$('#rate_sqft_extra_4').val();
            $('#total_replacement_cost').val((totalReplacementCost1.toFixed(2)).toLocaleString());
            val = $('#less_accrued_depreciation').val();
            professional_fees = $('#professional_fees').val();
            improvements = $('#improvements').val().replace(/[^0-9\.]/g, '') || 0;
            prcntVal = totalReplacementCost1*(val/100);
            subTota = $('#subimprove').val().replace(/[^0-9\.]/g, '');
            prcntValprofessional = subTota*(professional_fees/100);
            total = totalReplacementCost1 - Math.abs(prcntVal);
            console.log((prcntVal.toFixed(2)))
            $('#less_accrued_depreciation_total').val((prcntVal.toFixed(2)).toLocaleString());
            $('#professional_fees_total').val((prcntValprofessional.toFixed(2)).toLocaleString());
            $('#depreciated_value_building_only').val((total.toFixed(2)).toLocaleString());
            // $('#indicated_value').val(parseFloat(localStorage.getItem("net_land"))+parseFloat(total.toFixed(2)));
            $('#indicated_value').val((parseFloat($('#sub_total').val() || 0)+parseFloat(improvements)+parseFloat(total.toFixed(2))).toLocaleString());
            total_indicated_value = (parseFloat(prcntValprofessional))+(parseFloat($('#indicated_value').val().replace(/[^0-9\.]/g, '')));
            $('#total_indicated_value').val(total_indicated_value.toLocaleString());
            localStorage.setItem('indicated_value', parseFloat($('#sub_total').val() || 0)+parseFloat(improvements)+parseFloat(total.toFixed(2)));
            replaceWithCommas();
        });


        $('#size_save,#size_continue').click(function(){
             var val = 0;
            $("#sizeForm").find(':input');
            $('#sizeForm input, #sizeForm select').each(
                function(index){
                    var input = $(this);
                    // console.log('Name: ' + input.attr('name') + 'Value: ' + input.val());
                }
            );

            var valuation_id = $('#valuation_id').val();
            var formData = new FormData($('#sizeForm')[0]);

            // replace valuation sizes by current values
            valuationSizes={};
            $('.valuation_size_row').each(function(){
                valuationSizes[$(this).find('.valuation_sizes_room').val()+'_floor_'+$(this).find('.valuation_sizes_floor').val()]={width: $(this).find('.valuation_sizes_width').val(), height: $(this).find('.valuation_sizes_height').val()}

               // console.log(valuationSizes)
            });
            for(key in valuationSizes){
                if(valuationSizes[key].width != '' || valuationSizes[key].height != ''){
                    val += parseFloat((valuationSizes[key].width * valuationSizes[key].height).toFixed(2));
                     //console.log(val);
                }else{
                    val = "";
                }
            }

            fill_room_sizes(valuationSizes);
            savePropertyTab({
                // required
                url: '{{url("/valuations/save-valuations-size")}}',
                data: formData,
                //optional
                success: function(response){
                    //fill_room_sizes(valuationSizes);
                    $('.alert-success').html('Valuation updated successfully').show();
                    sizeCalculate();
                    location.reload();

                }
            });
            if(val != '' && val != 'NaN' && val != '0'){
                // alert(val);
                localStorage.setItem("building_cost", val);
                $("#building_cost").val(localStorage.getItem("building_cost"));
            }else{
                console.log("error");
                return true;
            }
        });


        function fill_room_sizes(valuationSizes){
            console.log(valuationSizes)
            for(key in valuationSizes){
                $('#room_'+key).val((valuationSizes[key].width * valuationSizes[key].height).toFixed(2));
            }
            var floor_values={},floor_id,room_total=0,current_val=0,total_area=0;
            $('#room_size_table tbody tr').not(':last-child').each(function(){
                room_total=0;
                $(this).find('input[id^=room_]').not('input[name$="[name]"]').each(function(){
                    floor_id=$(this).attr('id').split('_').pop();
                    if(typeof floor_values[floor_id] == 'undefined') floor_values[floor_id]=0;
                    if($(this).val() !=''){
                        current_val=parseFloat($(this).val());
                        floor_values[floor_id] +=current_val;
                        room_total +=current_val;
                    }
                });
                $(this).find('input[id^=total_room_]').val(room_total.toFixed(2));
            });
            for(key in floor_values){
                total_area +=floor_values[key];
                $('#total_floor_'+key).val(floor_values[key]);
            }
            $('#total_area').val(total_area);


        }

        function savePropertyTab(config){
            if(!config.url && config.data){
                console.log('Url endpoint || Data is mandatory');
                return;
            }localStorage.getItem('captitalizationValue')
            $.ajax({
                type: "POST",
                url: config.url,
                processData: false,
                data: config.data,
                contentType:false,
                success: function(response) {
                    if(typeof config.success == 'function'){
                        config.success(response);
                    }else{
                        $('.alert-success').html("Data updated successfully").show();
                    }
                },
                error: function(err){
                    if(typeof config.error == 'function'){
                        config.error(err);
                    }else{
                        $('.alert-error').html("Error occured. Please try again").show();
                    }
                }
            });
        }

        $("#roomForm:input").change(function(){
            var user = $('#roomForm input[name^="room"]');
            var pivot = 0;
            var sum = 0;
            var length = user.filter('input[name$="[area]"]').length;
            var custom_room_length = 0;
            var room_length = 0;
            user.filter('input[name$="[area]"]').each(function(index, element) {
                var str = this.name;
                if (str.match(/\d+/)[0] == pivot) {
                    if(!(this.value == '')){
                        sum += parseFloat(this.value);
                    }
                } else{
                    custom_room_length += sum || 0;
                    $('#total_room_custom_'+pivot).val(sum);
                    console.log(sum);
                    pivot += 1;
                    sum = parseFloat(this.value);
                }

                if(length - 1 == index){
                    custom_room_length += sum || 0;
                    $('#total_room_custom_'+str.match(/\d+/)[0]).val(sum);
                    // console.log(sum);
                }
            });
            $('input[name^="room_area"]').not('input[name^="room_area_custom"]').each(function() {
                room_length += parseFloat($(this).val());
            });
            // console.log(parseFloat(custom_room_length)+parseFloat(room_length));
            $('#total_area').val(parseFloat(custom_room_length)+parseFloat(room_length));
            $('#building_cost').val(parseFloat(custom_room_length)+parseFloat(room_length));
            localStorage.setItem('building_cost', parseFloat(custom_room_length)+parseFloat(room_length));
            console.log(localStorage);
        });
        /* End */

        $(".other-tr").change(function(){
             sizeCalculate();
        });
            //iterate through each row in the table
            function sizeCalculate(){

                var total=0;
                $(".basement").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        total+=parseInt($(this).val());
                    }
                });
                $(".basement_total").val(total);
                var ground=0;
                $(".ground").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        ground+=parseInt($(this).val());
                    }
                });
                $(".ground_total").val(ground);

                var first=0;
                $(".first").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first+=parseInt($(this).val());
                    }
                });
                $(".first_total").val(first);

                var second=0;
                $(".second").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        second+=parseInt($(this).val());
                    }
                });
                $(".second_total").val(second);

                var third=0;
                $(".third").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        third+=parseInt($(this).val());
                    }
                });
                $(".third_total").val(third);

                var first_base_tot = 0;
                $(".first_base").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_base_tot+=parseInt($(this).val());
                    }
                });
                $(".first_base_total").val(first_base_tot);
                $("#basement_cost").val(first_base_tot);
                var first_ground=0;
                $(".first_ground").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_ground+=parseInt($(this).val());
                    }
                });
                $(".first_ground_total").val(first_ground);

                var  first_second=0;
                $(".first_second").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_second+=parseInt($(this).val());
                    }
                });
                $(".first_first_total").val(first_second);

                var first_second_floor=0;
                $(".first_second_floor").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_second_floor+=parseInt($(this).val());
                    }
                });
                $(".first_second_total").val(first_second_floor);

                 var first_third = 0;
                $(".first_third").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_third+=parseInt($(this).val());
                    }
                });
                $(".first_third_total").val(first_third);


                var first_others = 0
                $(".first_others").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_others+=parseInt($(this).val());
                    }
                });
                $(".first_others_total").val(first_others);


                var first_total_val = 0;
                $(".first_total_val").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        first_total_val+=parseInt($(this).val());
                    }
                });
                $(".first_total_total").val(first_total_val);
                $("#building_cost").val(first_total_val);
                var other_first=0;
                $(".other_first").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        other_first+=parseInt($(this).val());
                    }
                });
                $(".other_first_val_tot").val(other_first);

                var other_second=0;
                $(".other_second").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        other_second+=parseInt($(this).val());
                    }
                });
                $(".other_second_val_tot").val(other_second);
                $("#garages").val(parseInt($("#patios_total").val())+parseInt($('#garages_total').val()));
                var other_third=0;
                $(".other_third").each(function(){
                    if(!isNaN(parseInt($(this).val())))
                    {
                        other_third+=parseInt($(this).val());
                    }
                });
                $(".other_third_val_tot").val(other_third);

            }
            //the value of sum needs to be reset for each row, so it has to be set inside the row loop




        $('.rate_sqft_land_area_net').on('change', function() {
           netvalue = $(this).closest('.main-grp').find('.land_net_area').val();
            var totalLandValue1 = netvalue.replace(/[^0-9\.]/g, '')*$(this).val().replace(/[^0-9\.]/g, '');
            $(this).closest('.main-grp').find('.land_value').val(totalLandValue1);
            var land_value_totsl=0;
            $(".land_value").each(function(){
                if($(this).val())
                {
                    land_value_totsl+=parseFloat($(this).val());
                }
            });
            $(".sub_total").val(land_value_totsl);
            var total=0;
            $('#indicated_value').val(parseFloat(land_value_totsl)+parseFloat(total.toFixed(2)));
            improvements = $('#improvements').val().replace(/[^0-9\.]/g, '') || 0;
            $('#indicated_value').val((parseFloat($('#sub_total').val())+parseFloat(improvements)+parseFloat(total.toFixed(2))).toLocaleString());
            localStorage.setItem('indicated_value', parseFloat($('#sub_total').val())+parseFloat(improvements)+parseFloat(total.toFixed(2)));
            //replaceWithCommas();

        });
        $(document).mouseup(function(e) {
            var $target = $(e.target);
            // get any forms with changes that are not the current form or do not contain the clicked element
            var $otherFormsWithChanges = $('.pending').filter(function() {
                var $this=$(this);
                return $this.hasClass('pending') && (!$this.is($target) || $this.has($target).length !=0);
            });
            // if another form has a change, thow up a message
            // allow the user to go back to the form or ignore the changes
            if ($otherFormsWithChanges.length > 0 && $otherFormsWithChanges.has($target).length===0 ) {
                var c = confirm("You have unsaved changes.\n\n Click cancel to go back to the unsaved form or OK to ignore");
                c ? $otherFormsWithChanges.removeClass('pending') : $otherFormsWithChanges.find('input, select, textarea').focus();
            }
        });

        $('.property-form').on('keyup change', 'input, select, textarea', function() {
            $(this).closest('.property-form').addClass('pending');
        });

        $('.save').click(function() {
            // save data...
            $(this).closest('.property-form').removeClass('pending');
        });

    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.2/js/toastr.min.js"></script>

@stop
