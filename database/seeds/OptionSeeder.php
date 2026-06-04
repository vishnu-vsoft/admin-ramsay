<?php

use Illuminate\Database\Seeder;

class OptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('re_features_option_groups')->delete();
$options_groups=array(
    array('name' => "Property Right Appraised",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 1,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "This Appraisal Report Represents the market Value",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 1,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Is the Subject A Fractional Interest. Physical Segment or Partial Holding? (If Yes, Comments Required)",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Is there a caveat on the property title",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Purpose of Appraisal",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 1,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Intended use of Appraisal",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Requested By",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Highest And Best User of Subject Property",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Nature of District",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Trend of District",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Build Up",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Age",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Condition",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Size",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Land Use Change",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Market Overview Supply",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Market Overview Demand",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Price Trends",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Preominant Occupancy",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Land Data Source",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Topography",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Utilities",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Features",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Electrical",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Driveway ",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Surface",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    array('name' => "Parking ",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    // array('name' => "Surface",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1),
    // array('name' => "Parking ",'table_name1' => 'valuation_requests','table_name2' => 1,'multiselect_integer' => 0,'mandatory' => 1,'active'=>1,'type' => 1)

);




    DB::table('re_features_option_groups')->insert($options_groups);




    DB::table('re_features')->delete();
    $options=array(
        array('name' => "Fee Simple",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 1,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Leasehold",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 1,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Cooperative",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 1,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Condominism",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 1,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Co-ownership",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 1,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),


        array('name' => "Current",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 2,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Retrospective",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 2,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Prospective",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 2,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Yes",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 3,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "No",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 3,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Yes",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 4,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "No",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 4,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "To estimate market value",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 5,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Insurance",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 5,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 5,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation For Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 5,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Mortage Financing",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 6,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Insurance",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 6,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Sale",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 6,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 6,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Intended Users",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 6,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Client Above",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 7,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 7,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Intended Users",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 7,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),


        array('name' => "As Is",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 8,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 8,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation For Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 8,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),


        array('name' => "Residental",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Rural",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Commercial",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Industrial",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation For Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 9,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Improving",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Stable",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Transition",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Deterioriating",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Commercial",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation For Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 10,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),



        array('name' => "Over 75%",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 11,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "25-75%",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 11,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Under 25%",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 11,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 11,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Newer",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 12,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Similar",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 12,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Older",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 12,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 12,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Super",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 13,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Similar",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 13,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Older",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 13,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 13,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Larger",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 14,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Similar",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 14,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Smaller",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 14,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 14,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Likely",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 15,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Not Likely",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 15,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "In Progress",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 15,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "N/A",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 15,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Good",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 16,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Average",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 16,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Fair",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 16,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Poor",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 16,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Good",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 17,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Average",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 17,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Fair",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 17,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Poor",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 17,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Increasing",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 18,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Stable",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 18,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Declining",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 18,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Owner",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 19,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Tenant",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 19,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Commercial",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 19,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 19,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "N/A",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 19,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Increasing",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 20,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Stable",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 20,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Declining",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 20,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Increasing",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 21,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Stable",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 21,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Declining",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 21,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),

        array('name' => "Telephone",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Sanitary System",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Septice System",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Municiple Water",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Well",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Natural Gas",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Strom Sewer",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Open Ditch",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Cistem",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 22,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Paved Road",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Side Walk",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Street Lights",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Gravel Road",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Curbs",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Cable Vision",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Lane",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 23,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Underground",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 24,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Overhead",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 24,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 24,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 24,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Private",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Mutual",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Single",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Double",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "None",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Asphalt",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others ",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 25,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Concrete",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Asphalt",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Stone",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Gravel",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Brick",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 26,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

        array('name' => "Garage",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Carspot",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Street",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Driveway",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Other",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 0,'icon'=>1,'active' => 1),
        array('name' => "Explanation for Others",'value' => 1,'parent_id' => 1,'re_feature_option_group_id' => 27,'order' => 1,'is_text' => 1,'icon'=>1,'active' => 1),

    );


        DB::table('re_features')->insert($options);
    }
}
