<table class="data-table data-tables-pagination responsive nowrap"
data-order="[[ 1, &quot;desc&quot; ]]">
<thead>
<tr>
    <th>No</th>
    <th>Images</th>
    <th>Picture</th>
    <th>Property</th>
    <th>Property Category</th>
    <th>Property Type</th>
    <th>Transaction Type</th>
    <th>Property Description</th>

    <th>Location</th>
    <th>Latitude</th>
    <th>Longitude </th>
    <th>Parish</th>
    {{-- <th>Client</th> --}}
    <th>Land Tax ref #</th>
    <th>Price</th>
    <th>Bedrooms</th>
    <th>Bathrooms</th>
    <th>Land Area</th>
    <th>Floor Area</th>
    <th>Status</th>
</thead>
<tbody>

@if(isset($data))
{{-- @php print_r($data); exit;@endphp --}}

 <input type="hidden" name="print" id="print" value="0" >

 @foreach($data as $datum)
     <tr>
         <td>{{$datum->id}}</td>
         <td>
             {{ $datum->images_s3 }}
        </td>
         <td>
            @if($datum->image_order !='')
            @php $arr = json_decode($datum->image_order);
    usort($arr, function($a, $b) { //Sort the array using a user defined function
    return $a->order > $b->order ? 1 : -1; //Compare the orders
    });
            @endphp
               @foreach($arr as $image)
                @if($image->order==1)
        {{@$image->image}}
        @endif
              @endforeach
            @endif

         </td>
         @php

             DB::enableQueryLog();
                $feature_options =  DB::table('re_features')
               ->join('re_features_option_groups', 're_features.re_feature_option_group_id', '=', 're_features_option_groups.id')
               ->join('re_property_features', 're_features.id', '=', 're_property_features.feature_id')
               ->select('re_features.*')
               ->where('re_features_option_groups.name', 'Transaction type')
               ->where('re_property_features.property_id', $datum->id)
               ->first();

                $category_type =  DB::table('re_category_types')->where('id', $datum->category->category_type)->first();

         @endphp
         <td>{{$datum->name}}</td>
         <td>{{@$datum->category->name}}</td>
         <td>{{$category_type->name }}</td>
         <td>{{@$feature_options->name}}</td>
         <td>{{$datum->description}}</td>

         <td>{{@$datum->location}}</td>
         <td>{{@$datum->address->latitude}}</td>
         <td>{{@$datum->address->longitude}}</td>
     <td>
         @if($datum->city_id > 0)

             {{@$datum->city->name}}
     @endif
     </td>
         {{-- <td>@if($datum->crm_contact_id > 0){{$datum->contact->full_name}}  @endif </td> --}}
         <td>{{$datum->land_tax_ref}}</td>
         <td>{{number_format(@$datum->price)}} {{@$datum->currency->title}}<input type="hidden" value="{{$datum->price}}" class="price"></td>
         <td>{{$datum->number_bedroom}}</td>
         <td>{{$datum->number_bathroom}} </td>
         <td>{{$datum->land_area}} </td>
         <td>{{$datum->floor_area}} </td>
         <td>
             @php
                 $statuses =  DB::table('re_properties')
                ->join('statuses', 'statuses.id', '=', 're_properties.status_id')

                ->where('re_properties.status_id', $datum->status_id)
                ->where('re_properties.status_id', $datum->status_id)
                ->first();
             @endphp
        <span class="{{@$statuses->class_name}}"> {{@$statuses->name}}</span>

            </td>
     </tr>
 @endforeach
@endif
</tbody>
</table>
