<?php
# vdc_script_display.php
# 
# Copyright (C) 2026  Matt Florell <vicidial@gmail.com>    LICENSE: AGPLv2
#
# This script is designed display the contents of the SCRIPT tab in the agent interface
#
# CHANGELOG:
# 90824-1435 - First build of script
# 90827-1548 - Added list override script option
# 91204-1913 - Added recording_filename and recording_id variables
# 91211-1103 - Added user_custom_... variables
# 100116-0702 - Added preset variables
# 100127-1611 - Added ignore_list_script_override option
# 100823-1644 - Added DID variables
# 100902-1344 - Added closecallid, xfercallid, agent_log_id variables
# 110420-1201 - Added web_vars variable
# 110730-2339 - Added call_id variable
# 120227-2017 - Added parsing of IGNORENOSCROLL option in script to force scroll
# 130328-0013 - Converted ereg to preg functions
# 130402-2255 - Added user_group variable
# 130603-2206 - Added login lockout for 15 minutes after 10 failed logins, and other security fixes
# 130705-1513 - Added optional encrypted passwords compatibility
# 130802-1035 - Changed to PHP mysqli functions
# 140429-2034 - Added TABLEper_call_notes display script variable
# 140623-2114 - Added script_override variable
# 140630-1023 - Added full_script_height script variable
# 140710-2143 - Added session_name variable
# 140810-1857 - Changed to use QXZ function for echoing text
# 141118-1422 - Added agent_email variable
# 141216-2121 - Added language settings lookups and user/pass variable standardization
# 150703-2034 - Added option to fully urlencode variables if IFRAME is used in script Issue #864
# 150725-1622 - Added entry_date variable
# 150923-2028 - Added DID custom variables
# 160818-1226 - Added MANUALDIALLINK option
# 170317-2315 - Fixed in-group list script override issue, added debug
# 170526-2343 - Added additional variable filtering
# 171006-2055 - Added inbound_list_script_override option
# 171126-1124 - Added email message display from inbound emails only
# 180224-1406 - Added LOGINvar variables, and options.php $INSERT_ variables
# 180327-1356 - Added code for LOCALFQDN conversion to browser-used server URL for script iframes
# 191013-2145 - Fixes for PHP7
# 191031-1158 - Added Script2 feature
# 201117-2107 - Changes for better compatibility with non-latin data input
# 210616-2100 - Added optional CORS support, see options.php for details
# 210825-0858 - Fix for security issue
# 220219-0144 - Added allow_web_debug system setting
# 220901-0849 - Added campaign user_group_script option
# 230518-1046 - Added in-group and campaign custom fields 1-5, for script/webform/dispo-call-url use
# 260302-1410 - Code updates for PHP8 compatibility
# 260501-0808 - Fix for regex bug
# 261205-0838 - Added custom 6-10 for campaigns and in-groups
#

$version = '2.14-44';
$build = '261205-0838';
$php_script = 'vdc_script_display.php';

require_once("dbconnect_mysqli.php");
require_once("functions.php");

if (isset($_GET["lead_id"]))	{$lead_id=$_GET["lead_id"];}
	elseif (isset($_POST["lead_id"]))	{$lead_id=$_POST["lead_id"];}
	else {$lead_id=0;}
if (isset($_GET["vendor_id"]))	{$vendor_id=$_GET["vendor_id"];}
	elseif (isset($_POST["vendor_id"]))	{$vendor_id=$_POST["vendor_id"];}
	else {$vendor_id="";}
	$vendor_lead_code = $vendor_id;
if (isset($_GET["list_id"]))	{$list_id=$_GET["list_id"];}
	elseif (isset($_POST["list_id"]))	{$list_id=$_POST["list_id"];}
	else {$list_id=0;}
if (isset($_GET["gmt_offset_now"]))	{$gmt_offset_now=$_GET["gmt_offset_now"];}
	elseif (isset($_POST["gmt_offset_now"]))	{$gmt_offset_now=$_POST["gmt_offset_now"];}
	else {$gmt_offset_now="";}
if (isset($_GET["phone_code"]))	{$phone_code=$_GET["phone_code"];}
	elseif (isset($_POST["phone_code"]))	{$phone_code=$_POST["phone_code"];}
	else {$phone_code="";}
if (isset($_GET["phone_number"]))	{$phone_number=$_GET["phone_number"];}
	elseif (isset($_POST["phone_number"]))	{$phone_number=$_POST["phone_number"];}
	else {$phone_number="";}
if (isset($_GET["title"]))	{$title=$_GET["title"];}
	elseif (isset($_POST["title"]))	{$title=$_POST["title"];}
	else {$title="";}
if (isset($_GET["first_name"]))	{$first_name=$_GET["first_name"];}
	elseif (isset($_POST["first_name"]))	{$first_name=$_POST["first_name"];}
	else {$first_name="";}
if (isset($_GET["middle_initial"]))	{$middle_initial=$_GET["middle_initial"];}
	elseif (isset($_POST["middle_initial"]))	{$middle_initial=$_POST["middle_initial"];}
	else {$middle_initial="";}
if (isset($_GET["last_name"]))	{$last_name=$_GET["last_name"];}
	elseif (isset($_POST["last_name"]))	{$last_name=$_POST["last_name"];}
	else {$last_name="";}
if (isset($_GET["address1"]))	{$address1=$_GET["address1"];}
	elseif (isset($_POST["address1"]))	{$address1=$_POST["address1"];}
	else {$address1="";}
if (isset($_GET["address2"]))	{$address2=$_GET["address2"];}
	elseif (isset($_POST["address2"]))	{$address2=$_POST["address2"];}
	else {$address2="";}
if (isset($_GET["address3"]))	{$address3=$_GET["address3"];}
	elseif (isset($_POST["address3"]))	{$address3=$_POST["address3"];}
	else {$address3="";}
if (isset($_GET["city"]))	{$city=$_GET["city"];}
	elseif (isset($_POST["city"]))	{$city=$_POST["city"];}
	else {$city="";}
if (isset($_GET["state"]))	{$state=$_GET["state"];}
	elseif (isset($_POST["state"]))	{$state=$_POST["state"];}
	else {$state="";}
if (isset($_GET["province"]))	{$province=$_GET["province"];}
	elseif (isset($_POST["province"]))	{$province=$_POST["province"];}
	else {$province="";}
if (isset($_GET["postal_code"]))	{$postal_code=$_GET["postal_code"];}
	elseif (isset($_POST["postal_code"]))	{$postal_code=$_POST["postal_code"];}
	else {$postal_code="";}
if (isset($_GET["country_code"]))	{$country_code=$_GET["country_code"];}
	elseif (isset($_POST["country_code"]))	{$country_code=$_POST["country_code"];}
	else {$country_code="";}
if (isset($_GET["gender"]))	{$gender=$_GET["gender"];}
	elseif (isset($_POST["gender"]))	{$gender=$_POST["gender"];}
	else {$gender="";}
if (isset($_GET["date_of_birth"]))	{$date_of_birth=$_GET["date_of_birth"];}
	elseif (isset($_POST["date_of_birth"]))	{$date_of_birth=$_POST["date_of_birth"];}
	else {$date_of_birth="";}
if (isset($_GET["alt_phone"]))	{$alt_phone=$_GET["alt_phone"];}
	elseif (isset($_POST["alt_phone"]))	{$alt_phone=$_POST["alt_phone"];}
	else {$alt_phone="";}
if (isset($_GET["email"]))	{$email=$_GET["email"];}
	elseif (isset($_POST["email"]))	{$email=$_POST["email"];}
	else {$email="";}
if (isset($_GET["security_phrase"]))	{$security_phrase=$_GET["security_phrase"];}
	elseif (isset($_POST["security_phrase"]))	{$security_phrase=$_POST["security_phrase"];}
	else {$security_phrase="";}
if (isset($_GET["comments"]))	{$comments=$_GET["comments"];}
	elseif (isset($_POST["comments"]))	{$comments=$_POST["comments"];}
	else {$comments="";}
if (isset($_GET["user"]))	{$user=$_GET["user"];}
	elseif (isset($_POST["user"]))	{$user=$_POST["user"];}
	else {$user="";}
if (isset($_GET["pass"]))	{$pass=$_GET["pass"];}
	elseif (isset($_POST["pass"]))	{$pass=$_POST["pass"];}
	else {$pass="";}
if (isset($_GET["campaign"]))	{$campaign=$_GET["campaign"];}
	elseif (isset($_POST["campaign"]))	{$campaign=$_POST["campaign"];}
	else {$campaign="";}
if (isset($_GET["phone_login"]))	{$phone_login=$_GET["phone_login"];}
	elseif (isset($_POST["phone_login"]))	{$phone_login=$_POST["phone_login"];}
	else {$phone_login="";}
if (isset($_GET["original_phone_login"]))	{$original_phone_login=$_GET["original_phone_login"];}
	elseif (isset($_POST["original_phone_login"]))	{$original_phone_login=$_POST["original_phone_login"];}
	else {$original_phone_login="";}
if (isset($_GET["phone_pass"]))	{$phone_pass=$_GET["phone_pass"];}
	elseif (isset($_POST["phone_pass"]))	{$phone_pass=$_POST["phone_pass"];}
	else {$phone_pass="";}
if (isset($_GET["fronter"]))	{$fronter=$_GET["fronter"];}
	elseif (isset($_POST["fronter"]))	{$fronter=$_POST["fronter"];}
	else {$fronter="";}
if (isset($_GET["closer"]))	{$closer=$_GET["closer"];}
	elseif (isset($_POST["closer"]))	{$closer=$_POST["closer"];}
	else {$closer="";}
if (isset($_GET["group"]))	{$group=$_GET["group"];}
	elseif (isset($_POST["group"]))	{$group=$_POST["group"];}
	else {$group="";}
if (isset($_GET["channel_group"]))	{$channel_group=$_GET["channel_group"];}
	elseif (isset($_POST["channel_group"]))	{$channel_group=$_POST["channel_group"];}
	else {$channel_group="";}
if (isset($_GET["SQLdate"]))	{$SQLdate=$_GET["SQLdate"];}
	elseif (isset($_POST["SQLdate"]))	{$SQLdate=$_POST["SQLdate"];}
	else {$SQLdate="";}
if (isset($_GET["epoch"]))	{$epoch=$_GET["epoch"];}
	elseif (isset($_POST["epoch"]))	{$epoch=$_POST["epoch"];}
	else {$epoch=0;}
if (isset($_GET["uniqueid"]))	{$uniqueid=$_GET["uniqueid"];}
	elseif (isset($_POST["uniqueid"]))	{$uniqueid=$_POST["uniqueid"];}
	else {$uniqueid="";}
if (isset($_GET["customer_zap_channel"]))	{$customer_zap_channel=$_GET["customer_zap_channel"];}
	elseif (isset($_POST["customer_zap_channel"]))	{$customer_zap_channel=$_POST["customer_zap_channel"];}
	else {$customer_zap_channel="";}
if (isset($_GET["customer_server_ip"]))	{$customer_server_ip=$_GET["customer_server_ip"];}
	elseif (isset($_POST["customer_server_ip"]))	{$customer_server_ip=$_POST["customer_server_ip"];}
	else {$customer_server_ip="";}
if (isset($_GET["server_ip"]))	{$server_ip=$_GET["server_ip"];}
	elseif (isset($_POST["server_ip"]))	{$server_ip=$_POST["server_ip"];}
if (isset($_GET["SIPexten"]))	{$SIPexten=$_GET["SIPexten"];}
	elseif (isset($_POST["SIPexten"]))	{$SIPexten=$_POST["SIPexten"];}
	else {$SIPexten="";}
if (isset($_GET["session_id"]))	{$session_id=$_GET["session_id"];}
	elseif (isset($_POST["session_id"]))	{$session_id=$_POST["session_id"];}
	else {$session_id="";}
if (isset($_GET["phone"]))	{$phone=$_GET["phone"];}
	elseif (isset($_POST["phone"]))	{$phone=$_POST["phone"];}
	else {$phone="";}
if (isset($_GET["parked_by"]))	{$parked_by=$_GET["parked_by"];}
	elseif (isset($_POST["parked_by"]))	{$parked_by=$_POST["parked_by"];}
	else {$parked_by="";}
if (isset($_GET["dispo"]))	{$dispo=$_GET["dispo"];}
	elseif (isset($_POST["dispo"]))	{$dispo=$_POST["dispo"];}
	else {$dispo="";}
if (isset($_GET["dialed_number"]))	{$dialed_number=$_GET["dialed_number"];}
	elseif (isset($_POST["dialed_number"]))	{$dialed_number=$_POST["dialed_number"];}
	else {$dialed_number="";}
if (isset($_GET["dialed_label"]))	{$dialed_label=$_GET["dialed_label"];}
	elseif (isset($_POST["dialed_label"]))	{$dialed_label=$_POST["dialed_label"];}
	else {$dialed_label="";}
if (isset($_GET["source_id"]))	{$source_id=$_GET["source_id"];}
	elseif (isset($_POST["source_id"]))	{$source_id=$_POST["source_id"];}
	else {$source_id="";}
if (isset($_GET["rank"]))	{$rank=$_GET["rank"];}
	elseif (isset($_POST["rank"]))	{$rank=$_POST["rank"];}
	else {$rank="";}
if (isset($_GET["owner"]))	{$owner=$_GET["owner"];}
	elseif (isset($_POST["owner"]))	{$owner=$_POST["owner"];}
	else {$owner="";}
if (isset($_GET["camp_script"]))	{$camp_script=$_GET["camp_script"];}
	elseif (isset($_POST["camp_script"]))	{$camp_script=$_POST["camp_script"];}
	else {$camp_script="";}
if (isset($_GET["in_script"]))	{$in_script=$_GET["in_script"];}
	elseif (isset($_POST["in_script"]))	{$in_script=$_POST["in_script"];}
	else {$in_script="";}
if (isset($_GET["SCRIPTcamp_script"]))	{$SCRIPTcamp_script=$_GET["SCRIPTcamp_script"];}
	elseif (isset($_POST["SCRIPTcamp_script"]))	{$SCRIPTcamp_script=$_POST["SCRIPTcamp_script"];}
	else {$SCRIPTcamp_script="";}
if (isset($_GET["SCRIPTin_script"]))	{$SCRIPTin_script=$_GET["SCRIPTin_script"];}
	elseif (isset($_POST["SCRIPTin_script"]))	{$SCRIPTin_script=$_POST["SCRIPTin_script"];}
	else {$SCRIPTin_script="";}
if (isset($_GET["script_width"]))	{$script_width=$_GET["script_width"];}
	elseif (isset($_POST["script_width"]))	{$script_width=$_POST["script_width"];}
	else {$script_width=0;}
if (isset($_GET["script_height"]))	{$script_height=$_GET["script_height"];}
	elseif (isset($_POST["script_height"]))	{$script_height=$_POST["script_height"];}
	else {$script_height=0;}
if (isset($_GET["fullname"]))	{$fullname=$_GET["fullname"];}
	elseif (isset($_POST["fullname"]))	{$fullname=$_POST["fullname"];}
	else {$fullname="";}
if (isset($_GET["agent_email"]))	{$agent_email=$_GET["agent_email"];}
	elseif (isset($_POST["agent_email"]))	{$agent_email=$_POST["agent_email"];}
	else {$agent_email="";}
if (isset($_GET["recording_filename"]))	{$recording_filename=$_GET["recording_filename"];}
	elseif (isset($_POST["recording_filename"]))	{$recording_filename=$_POST["recording_filename"];}
	else {$recording_filename="";}
if (isset($_GET["recording_id"]))	{$recording_id=$_GET["recording_id"];}
	elseif (isset($_POST["recording_id"]))	{$recording_id=$_POST["recording_id"];}
	else {$recording_id=0;}
if (isset($_GET["user_custom_one"]))	{$user_custom_one=$_GET["user_custom_one"];}
	elseif (isset($_POST["user_custom_one"]))	{$user_custom_one=$_POST["user_custom_one"];}
	else {$user_custom_one="";}
if (isset($_GET["user_custom_two"]))	{$user_custom_two=$_GET["user_custom_two"];}
	elseif (isset($_POST["user_custom_two"]))	{$user_custom_two=$_POST["user_custom_two"];}
	else {$user_custom_two="";}
if (isset($_GET["user_custom_three"]))	{$user_custom_three=$_GET["user_custom_three"];}
	elseif (isset($_POST["user_custom_three"]))	{$user_custom_three=$_POST["user_custom_three"];}
	else {$user_custom_three="";}
if (isset($_GET["user_custom_four"]))	{$user_custom_four=$_GET["user_custom_four"];}
	elseif (isset($_POST["user_custom_four"]))	{$user_custom_four=$_POST["user_custom_four"];}
	else {$user_custom_four="";}
if (isset($_GET["user_custom_five"]))	{$user_custom_five=$_GET["user_custom_five"];}
	elseif (isset($_POST["user_custom_five"]))	{$user_custom_five=$_POST["user_custom_five"];}
	else {$user_custom_five="";}
if (isset($_GET["preset_number_a"]))	{$preset_number_a=$_GET["preset_number_a"];}
	elseif (isset($_POST["preset_number_a"]))	{$preset_number_a=$_POST["preset_number_a"];}
	else {$preset_number_a="";}
if (isset($_GET["preset_number_b"]))	{$preset_number_b=$_GET["preset_number_b"];}
	elseif (isset($_POST["preset_number_b"]))	{$preset_number_b=$_POST["preset_number_b"];}
	else {$preset_number_b="";}
if (isset($_GET["preset_number_c"]))	{$preset_number_c=$_GET["preset_number_c"];}
	elseif (isset($_POST["preset_number_c"]))	{$preset_number_c=$_POST["preset_number_c"];}
	else {$preset_number_c="";}
if (isset($_GET["preset_number_d"]))	{$preset_number_d=$_GET["preset_number_d"];}
	elseif (isset($_POST["preset_number_d"]))	{$preset_number_d=$_POST["preset_number_d"];}
	else {$preset_number_d="";}
if (isset($_GET["preset_number_e"]))	{$preset_number_e=$_GET["preset_number_e"];}
	elseif (isset($_POST["preset_number_e"]))	{$preset_number_e=$_POST["preset_number_e"];}
	else {$preset_number_e="";}
if (isset($_GET["preset_number_f"]))	{$preset_number_f=$_GET["preset_number_f"];}
	elseif (isset($_POST["preset_number_f"]))	{$preset_number_f=$_POST["preset_number_f"];}
	else {$preset_number_f="";}
if (isset($_GET["preset_dtmf_a"]))	{$preset_dtmf_a=$_GET["preset_dtmf_a"];}
	elseif (isset($_POST["preset_dtmf_a"]))	{$preset_dtmf_a=$_POST["preset_dtmf_a"];}
	else {$preset_dtmf_a="";}
if (isset($_GET["preset_dtmf_b"]))	{$preset_dtmf_b=$_GET["preset_dtmf_b"];}
	elseif (isset($_POST["preset_dtmf_b"]))	{$preset_dtmf_b=$_POST["preset_dtmf_b"];}
	else {$preset_dtmf_b="";}
if (isset($_GET["did_id"]))				{$did_id=$_GET["did_id"];}
	elseif (isset($_POST["did_id"]))	{$did_id=$_POST["did_id"];}
	else {$did_id="";}
if (isset($_GET["did_extension"]))			{$did_extension=$_GET["did_extension"];}
	elseif (isset($_POST["did_extension"]))	{$did_extension=$_POST["did_extension"];}
	else {$did_extension="";}
if (isset($_GET["did_pattern"]))			{$did_pattern=$_GET["did_pattern"];}
	elseif (isset($_POST["did_pattern"]))	{$did_pattern=$_POST["did_pattern"];}
	else {$did_pattern="";}
if (isset($_GET["did_description"]))			{$did_description=$_GET["did_description"];}
	elseif (isset($_POST["did_description"]))	{$did_description=$_POST["did_description"];}
	else {$did_description="";}
if (isset($_GET["closecallid"]))			{$closecallid=$_GET["closecallid"];}
	elseif (isset($_POST["closecallid"]))	{$closecallid=$_POST["closecallid"];}
	else {$closecallid=0;}
if (isset($_GET["xfercallid"]))				{$xfercallid=$_GET["xfercallid"];}
	elseif (isset($_POST["xfercallid"]))	{$xfercallid=$_POST["xfercallid"];}
	else {$xfercallid="";}
if (isset($_GET["agent_log_id"]))			{$agent_log_id=$_GET["agent_log_id"];}
	elseif (isset($_POST["agent_log_id"]))	{$agent_log_id=$_POST["agent_log_id"];}
	else {$agent_log_id="";}
if (isset($_GET["ScrollDIV"]))			{$ScrollDIV=$_GET["ScrollDIV"];}
	elseif (isset($_POST["ScrollDIV"]))	{$ScrollDIV=$_POST["ScrollDIV"];}
	else {$ScrollDIV=0;}
if (isset($_GET["ignore_list_script"]))				{$ignore_list_script=$_GET["ignore_list_script"];}
	elseif (isset($_POST["ignore_list_script"]))	{$ignore_list_script=$_POST["ignore_list_script"];}
	else {$ignore_list_script="";}
if (isset($_GET["CF_uses_custom_fields"]))			{$CF_uses_custom_fields=$_GET["CF_uses_custom_fields"];}
	elseif (isset($_POST["CF_uses_custom_fields"]))	{$CF_uses_custom_fields=$_POST["CF_uses_custom_fields"];}
	else {$CF_uses_custom_fields="";}
if (isset($_GET["entry_list_id"]))			{$entry_list_id=$_GET["entry_list_id"];}
	elseif (isset($_POST["entry_list_id"]))	{$entry_list_id=$_POST["entry_list_id"];}
	else {$entry_list_id=0;}
if (isset($_GET["call_id"]))			{$call_id=$_GET["call_id"];}
	elseif (isset($_POST["call_id"]))	{$call_id=$_POST["call_id"];}
	else {$call_id="";}
if (isset($_GET["user_group"]))				{$user_group=$_GET["user_group"];}
	elseif (isset($_POST["user_group"]))	{$user_group=$_POST["user_group"];}
	else {$user_group="";}
if (isset($_GET["web_vars"]))			{$web_vars=$_GET["web_vars"];}
	elseif (isset($_POST["web_vars"]))	{$web_vars=$_POST["web_vars"];}
	else {$web_vars="";}
if (isset($_GET["orig_pass"]))			{$orig_pass=$_GET["orig_pass"];}
	elseif (isset($_POST["orig_pass"]))	{$orig_pass=$_POST["orig_pass"];}
	else {$orig_pass="";}
if (isset($_GET["called_count"]))			{$called_count=$_GET["called_count"];}
	elseif (isset($_POST["called_count"]))	{$called_count=$_POST["called_count"];}
	else {$called_count=0;}
if (isset($_GET["script_override"]))			{$script_override=$_GET["script_override"];}
	elseif (isset($_POST["script_override"]))	{$script_override=$_POST["script_override"];}
	else {$script_override="";}
if (isset($_GET["session_name"]))			{$session_name=$_GET["session_name"];}
	elseif (isset($_POST["session_name"]))	{$session_name=$_POST["session_name"];}
if (isset($_GET["entry_date"]))				{$entry_date=$_GET["entry_date"];}
	elseif (isset($_POST["entry_date"]))	{$entry_date=$_POST["entry_date"];}
	else {$entry_date="";}
if (isset($_GET["did_custom_one"]))				{$did_custom_one=$_GET["did_custom_one"];}
	elseif (isset($_POST["did_custom_one"]))	{$did_custom_one=$_POST["did_custom_one"];}
	else {$did_custom_one="";}
if (isset($_GET["did_custom_two"]))				{$did_custom_two=$_GET["did_custom_two"];}
	elseif (isset($_POST["did_custom_two"]))	{$did_custom_two=$_POST["did_custom_two"];}
	else {$did_custom_two="";}
if (isset($_GET["did_custom_three"]))			{$did_custom_three=$_GET["did_custom_three"];}
	elseif (isset($_POST["did_custom_three"]))	{$did_custom_three=$_POST["did_custom_three"];}
	else {$did_custom_three="";}
if (isset($_GET["did_custom_four"]))			{$did_custom_four=$_GET["did_custom_four"];}
	elseif (isset($_POST["did_custom_four"]))	{$did_custom_four=$_POST["did_custom_four"];}
	else {$did_custom_four="";}
if (isset($_GET["did_custom_five"]))			{$did_custom_five=$_GET["did_custom_five"];}
	elseif (isset($_POST["did_custom_five"]))	{$did_custom_five=$_POST["did_custom_five"];}
	else {$did_custom_five="";}
if (isset($_GET["email_row_id"]))			{$email_row_id=$_GET["email_row_id"];}
	elseif (isset($_POST["email_row_id"]))	{$email_row_id=$_POST["email_row_id"];}
	else {$email_row_id="";}
if (isset($_GET["DB"]))				{$DB=$_GET["DB"];}
	elseif (isset($_POST["DB"]))	{$DB=$_POST["DB"];}
if (isset($_GET["inOUT"]))			{$inOUT=$_GET["inOUT"];}
	elseif (isset($_POST["inOUT"]))	{$inOUT=$_POST["inOUT"];}
	else {$inOUT="";}
if (isset($_GET["LOGINvarONE"]))			{$LOGINvarONE=$_GET["LOGINvarONE"];}
	elseif (isset($_POST["LOGINvarONE"]))	{$LOGINvarONE=$_POST["LOGINvarONE"];}
	else {$LOGINvarONE="";}
if (isset($_GET["LOGINvarTWO"]))			{$LOGINvarTWO=$_GET["LOGINvarTWO"];}
	elseif (isset($_POST["LOGINvarTWO"]))	{$LOGINvarTWO=$_POST["LOGINvarTWO"];}
	else {$LOGINvarTWO="";}
if (isset($_GET["LOGINvarTHREE"]))			{$LOGINvarTHREE=$_GET["LOGINvarTHREE"];}
	elseif (isset($_POST["LOGINvarTHREE"]))	{$LOGINvarTHREE=$_POST["LOGINvarTHREE"];}
	else {$LOGINvarTHREE="";}
if (isset($_GET["LOGINvarFOUR"]))			{$LOGINvarFOUR=$_GET["LOGINvarFOUR"];}
	elseif (isset($_POST["LOGINvarFOUR"]))	{$LOGINvarFOUR=$_POST["LOGINvarFOUR"];}
	else {$LOGINvarFOUR="";}
if (isset($_GET["LOGINvarFIVE"]))			{$LOGINvarFIVE=$_GET["LOGINvarFIVE"];}
	elseif (isset($_POST["LOGINvarFIVE"]))	{$LOGINvarFIVE=$_POST["LOGINvarFIVE"];}
	else {$LOGINvarFIVE="";}
if (isset($_GET["script_span"]))			{$script_span=$_GET["script_span"];}
	elseif (isset($_POST["script_span"]))	{$script_span=$_POST["script_span"];}
	else {$script_span="";}
if (isset($_GET["user_group_script"]))			{$user_group_script=$_GET["user_group_script"];}
	elseif (isset($_POST["user_group_script"]))	{$user_group_script=$_POST["user_group_script"];}
	else {$user_group_script="";}
if (isset($_GET["UGscript_id"]))			{$UGscript_id=$_GET["UGscript_id"];}
	elseif (isset($_POST["UGscript_id"]))	{$UGscript_id=$_POST["UGscript_id"];}
	else {$UGscript_id="";}
if (isset($_GET["camp_custom_one"]))			{$camp_custom_one=$_GET["camp_custom_one"];}
	elseif (isset($_POST["camp_custom_one"]))	{$camp_custom_one=$_POST["camp_custom_one"];}
	else {$camp_custom_one="";}
if (isset($_GET["camp_custom_two"]))			{$camp_custom_two=$_GET["camp_custom_two"];}
	elseif (isset($_POST["camp_custom_two"]))	{$camp_custom_two=$_POST["camp_custom_two"];}
	else {$camp_custom_two="";}
if (isset($_GET["camp_custom_three"]))			{$camp_custom_three=$_GET["camp_custom_three"];}
	elseif (isset($_POST["camp_custom_three"]))	{$camp_custom_three=$_POST["camp_custom_three"];}
	else {$camp_custom_three="";}
if (isset($_GET["camp_custom_four"]))			{$camp_custom_four=$_GET["camp_custom_four"];}
	elseif (isset($_POST["camp_custom_four"]))	{$camp_custom_four=$_POST["camp_custom_four"];}
	else {$camp_custom_four="";}
if (isset($_GET["camp_custom_five"]))			{$camp_custom_five=$_GET["camp_custom_five"];}
	elseif (isset($_POST["camp_custom_five"]))	{$camp_custom_five=$_POST["camp_custom_five"];}
	else {$camp_custom_five="";}
if (isset($_GET["ig_custom_one"]))				{$ig_custom_one=$_GET["ig_custom_one"];}
	elseif (isset($_POST["ig_custom_one"]))		{$ig_custom_one=$_POST["ig_custom_one"];}
	else {$ig_custom_one="";}
if (isset($_GET["ig_custom_two"]))				{$ig_custom_two=$_GET["ig_custom_two"];}
	elseif (isset($_POST["ig_custom_two"]))		{$ig_custom_two=$_POST["ig_custom_two"];}
	else {$ig_custom_two="";}
if (isset($_GET["ig_custom_three"]))			{$ig_custom_three=$_GET["ig_custom_three"];}
	elseif (isset($_POST["ig_custom_three"]))	{$ig_custom_three=$_POST["ig_custom_three"];}
	else {$ig_custom_three="";}
if (isset($_GET["ig_custom_four"]))				{$ig_custom_four=$_GET["ig_custom_four"];}
	elseif (isset($_POST["ig_custom_four"]))	{$ig_custom_four=$_POST["ig_custom_four"];}
	else {$ig_custom_four="";}
if (isset($_GET["ig_custom_five"]))				{$ig_custom_five=$_GET["ig_custom_five"];}
	elseif (isset($_POST["ig_custom_five"]))	{$ig_custom_five=$_POST["ig_custom_five"];}
	else {$ig_custom_five="";}
if (isset($_GET["camp_custom_six"]))			{$camp_custom_six=$_GET["camp_custom_six"];}
	elseif (isset($_POST["camp_custom_six"]))	{$camp_custom_six=$_POST["camp_custom_six"];}
	else {$camp_custom_six="";}
if (isset($_GET["camp_custom_seven"]))			{$camp_custom_seven=$_GET["camp_custom_seven"];}
	elseif (isset($_POST["camp_custom_seven"]))	{$camp_custom_seven=$_POST["camp_custom_seven"];}
	else {$camp_custom_seven="";}
if (isset($_GET["camp_custom_eight"]))			{$camp_custom_eight=$_GET["camp_custom_eight"];}
	elseif (isset($_POST["camp_custom_eight"]))	{$camp_custom_eight=$_POST["camp_custom_eight"];}
	else {$camp_custom_eight="";}
if (isset($_GET["camp_custom_nine"]))			{$camp_custom_nine=$_GET["camp_custom_nine"];}
	elseif (isset($_POST["camp_custom_nine"]))	{$camp_custom_nine=$_POST["camp_custom_nine"];}
	else {$camp_custom_nine="";}
if (isset($_GET["camp_custom_ten"]))			{$camp_custom_ten=$_GET["camp_custom_ten"];}
	elseif (isset($_POST["camp_custom_ten"]))	{$camp_custom_ten=$_POST["camp_custom_ten"];}
	else {$camp_custom_ten="";}
if (isset($_GET["ig_custom_six"]))				{$ig_custom_six=$_GET["ig_custom_six"];}
	elseif (isset($_POST["ig_custom_six"]))		{$ig_custom_six=$_POST["ig_custom_six"];}
	else {$ig_custom_six="";}
if (isset($_GET["ig_custom_seven"]))				{$ig_custom_seven=$_GET["ig_custom_seven"];}
	elseif (isset($_POST["ig_custom_seven"]))		{$ig_custom_seven=$_POST["ig_custom_seven"];}
	else {$ig_custom_seven="";}
if (isset($_GET["ig_custom_eight"]))			{$ig_custom_eight=$_GET["ig_custom_eight"];}
	elseif (isset($_POST["ig_custom_eight"]))	{$ig_custom_eight=$_POST["ig_custom_eight"];}
	else {$ig_custom_eight="";}
if (isset($_GET["ig_custom_nine"]))				{$ig_custom_nine=$_GET["ig_custom_nine"];}
	elseif (isset($_POST["ig_custom_nine"]))	{$ig_custom_nine=$_POST["ig_custom_nine"];}
	else {$ig_custom_nine="";}
if (isset($_GET["ig_custom_ten"]))				{$ig_custom_ten=$_GET["ig_custom_ten"];}
	elseif (isset($_POST["ig_custom_ten"]))	{$ig_custom_ten=$_POST["ig_custom_ten"];}
	else {$ig_custom_ten="";}

# if options file exists, use the override values for the above variables
#   see the options-example.php file for more information
if (file_exists('options.php'))
	{
	require('options.php');
	}

header ("Content-type: text/html; charset=utf-8");
header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
header ("Pragma: no-cache");                          // HTTP/1.0

$txt = '.txt';
$StarTtime = date("U");
$NOW_DATE = date("Y-m-d");
$NOW_TIME = date("Y-m-d H:i:s");
$CIDdate = date("mdHis");
$ENTRYdate = date("YmdHis");
$MT[0]='';
$agents='@agents';
$script_height = ($script_height > 20 ? ($script_height - 20) : 0);
$full_script_height = ($script_height + 200);

$server_name = getenv("SERVER_NAME");
$server_port = getenv("SERVER_PORT");
$CL=':';
if (($server_port == '80') or ($server_port == '443') ) {$server_port='';}
else {$server_port = "$CL$server_port";}
$FQDN = "$server_name$server_port";

$IFRAME=0;
$IFRAMEencode=1;

# default optional vars if not set
if (!isset($format))   {$format="text";}
	if ($format == 'debug')	{$DB=1;}
if (!isset($ACTION))   {$ACTION="refresh";}
if (!isset($query_date)) {$query_date = $NOW_DATE;}

$user=preg_replace("/\'|\"|\\\\|;| /","",$user);
$pass=preg_replace("/\'|\"|\\\\|;| /","",$pass);

#############################################
##### START SYSTEM_SETTINGS AND USER LANGUAGE LOOKUP #####
$stmt = "SELECT use_non_latin,timeclock_end_of_day,agentonly_callback_campaign_lock,custom_fields_enabled,enable_languages,language_method,enable_second_script,allow_web_debug FROM system_settings;";
#if ($DB) {echo "$stmt\n";}
$rslt=mysql_to_mysqli($stmt, $link);
	if ($mel > 0) {mysql_error_logging($NOW_TIME,$link,$mel,$stmt,'00XXX',$user,$server_ip,$session_name,$one_mysql_log);}
$qm_conf_ct = mysqli_num_rows($rslt);
if ($qm_conf_ct > 0)
	{
	$row=mysqli_fetch_row($rslt);
	$non_latin =							$row[0];
	$timeclock_end_of_day =					$row[1];
	$agentonly_callback_campaign_lock =		$row[2];
	$custom_fields_enabled =				$row[3];
	$SSenable_languages =					$row[4];
	$SSlanguage_method =					$row[5];
	$SSenable_second_script =				$row[6];
	$SSallow_web_debug =					$row[7];
	}
if ($SSallow_web_debug < 1 || !isset($DB)) {$DB=0;   $format='text';}
$DB=preg_replace("/[^0-9]/","",$DB);

$VUselected_language = '';
$stmt="SELECT selected_language from vicidial_users where user='$user';";
if ($DB) {echo "|$stmt|\n";}
$rslt=mysql_to_mysqli($stmt, $link);
	if ($mel > 0) {mysql_error_logging($NOW_TIME,$link,$mel,$stmt,'00XXX',$user,$server_ip,$session_name,$one_mysql_log);}
$sl_ct = mysqli_num_rows($rslt);
if ($sl_ct > 0)
	{
	$row=mysqli_fetch_row($rslt);
	$VUselected_language =		$row[0];
	}
##### END SETTINGS LOOKUP #####
###########################################

$address1 = preg_replace("/\"|\\\\|;/",'-',$address1);
$address2 = preg_replace("/\"|\\\\|;/",'-',$address2);
$address3 = preg_replace("/\"|\\\\|;/",'-',$address3);
$agent_email = preg_replace("/\<|\>|\"|\\\\|;/",'-',$agent_email);
$agent_log_id = preg_replace("/\<|\>|\"|\\\\|;/",'-',$agent_log_id);
$alt_phone = preg_replace("/\"|\\\\|;/",'-',$alt_phone);
$call_id = preg_replace("/[^-_0-9a-zA-Z]/",'-',$call_id);
$called_count = preg_replace("/[^0-9]/",'',$called_count);
$camp_script = preg_replace("/\<|\>|\"|\\\\|;/",'-',$camp_script);
$channel_group = preg_replace("/\<|\>|\"|\\\\|;/",'-',$channel_group);
$city = preg_replace("/\"|\\\\|;/",'-',$city);
$closecallid = preg_replace("/[^0-9]/",'-',$closecallid);
$closer = preg_replace("/\<|\>|\"|\\\\|;/",'-',$closer);
$comments = preg_replace("/\"|\\\\|;/",'-',$comments);
$country_code = preg_replace("/\"|\\\\|;/",'-',$country_code);
$customer_server_ip = preg_replace("/\<|\>|\"|\\\\|;/",'-',$customer_server_ip);
$customer_zap_channel = preg_replace("/\<|\>|\"|\\\\|;/",'-',$customer_zap_channel);
$date_of_birth = preg_replace("/\"|\\\\|;/",'-',$date_of_birth);
$DB = preg_replace("/\"|\\\\|;/",'-',$DB);
$dialed_label = preg_replace("/\<|\>|\"|\\\\|;/",'-',$dialed_label);
$dialed_number = preg_replace("/\<|\>|\"|\\\\|;/",'-',$dialed_number);
$did_custom_five  = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_custom_five );
$did_custom_four = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_custom_four);
$did_custom_one = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_custom_one);
$did_custom_three = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_custom_three);
$did_custom_two = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_custom_two);
$did_description = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_description);
$did_extension = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_extension);
$did_id = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_id);
$did_pattern = preg_replace("/\<|\>|\"|\\\\|;/",'-',$did_pattern);
$dispo = preg_replace("/\<|\>|\"|\\\\|;/",'-',$dispo);
$email = preg_replace("/\"|\\\\|;/",'-',$email);
$email_row_id = preg_replace('/[^0-9]/', '', $email_row_id);
$entry_date = preg_replace("/\<|\>|\"|\\\\|;/",'-',$entry_date);
$entry_list_id = preg_replace("/[^0-9]/",'',$entry_list_id);
$epoch = preg_replace("/[^0-9]/",'',$epoch);
$first_name = preg_replace("/\"|\\\\|;/",'-',$first_name);
$fronter = preg_replace("/\<|\>|\"|\\\\|;/",'-',$fronter);
$fullname = preg_replace("/\<|\>|\"|\\\\|;/",'-',$fullname);
$gender = preg_replace("/\"|\\\\|;/",'-',$gender);
$gmt_offset_now = preg_replace("/\"|\\\\|;/",'-',$gmt_offset_now);
$ignore_list_script = preg_replace("/\<|\>|\"|\\\\|;/",'-',$ignore_list_script);
$in_script = preg_replace("/\<|\>|\"|\\\\|;/",'-',$in_script);
# $inOUT=preg_replace("/[^-_0-9a-zA-Z]/","",$inOUT);
$last_name = preg_replace("/\"|\\\\|;/",'-',$last_name);
$lead_id = preg_replace('/[^0-9]/', '', $lead_id);
$list_id = preg_replace('/[^0-9]/', '', $list_id);
$middle_initial = preg_replace("/\"|\\\\|;/",'-',$middle_initial);
$orig_pass = preg_replace("/\'|\"|\\\\|;| /","",$orig_pass);
$original_phone_login = preg_replace("/\<|\>|\"|\\\\|;/",'-',$original_phone_login);
$owner = preg_replace("/\<|\>|\"|\\\\|;/",'-',$owner);
$parked_by = preg_replace("/\<|\>|\"|\\\\|;/",'-',$parked_by);
$pass = preg_replace("/\<|\>|\"|\\\\|;/",'-',$pass);
$phone = preg_replace("/\<|\>|\"|\\\\|;/",'-',$phone);
$phone_code = preg_replace("/[^0-9]/","",$phone_code);
$phone_login = preg_replace("/\<|\>|\"|\\\\|;/",'-',$phone_login);
$phone_number = preg_replace("/[^0-9]/","",$phone_number);
$phone_pass = preg_replace("/\<|\>|\"|\\\\|;/",'-',$phone_pass);
$postal_code = preg_replace("/\"|\\\\|;/",'-',$postal_code);
$preset_dtmf_a = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_dtmf_a);
$preset_dtmf_b = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_dtmf_b);
$preset_number_a = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_a);
$preset_number_b = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_b);
$preset_number_c = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_c);
$preset_number_d = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_d);
$preset_number_e = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_e);
$preset_number_f = preg_replace("/\<|\>|\"|\\\\|;/",'-',$preset_number_f);
$province = preg_replace("/\"|\\\\|;/",'-',$province);
$rank = preg_replace("/\<|\>|\"|\\\\|;/",'-',$rank);
$recording_filename = preg_replace("/\<|\>|\"|\\\\|;/",'-',$recording_filename);
$recording_id = preg_replace("/[^0-9]/",'',$recording_id);
$script_height = preg_replace("/\<|\>|\"|\\\\|;/",'-',$script_height);
$script_override = preg_replace("/\<|\>|\"|\\\\|;/",'-',$script_override);
# $script_span=preg_replace("/[^-_0-9a-zA-Z]/","",$script_span);
$script_width = preg_replace("/[^0-9]/",'',$script_width);
$SCRIPTcamp_script = preg_replace("/\<|\>|\"|\\\\|;/",'-',$SCRIPTcamp_script);
$SCRIPTin_script = preg_replace("/\<|\>|\"|\\\\|;/",'-',$SCRIPTin_script);
$ScrollDIV = preg_replace("/[^0-9]/",'',$ScrollDIV);
$security_phrase = preg_replace("/\"|\\\\|;/",'-',$security_phrase);
$server_ip = preg_replace('/[^-\.\:\_0-9a-zA-Z]/','',$server_ip);
$session_id = preg_replace('/[^0-9]/','',$session_id);
$session_name = preg_replace("/\'|\"|\\\\|;/","",$session_name);
$SIPexten = preg_replace("/\<|\>|\"|\\\\|;/",'-',$SIPexten);
$source_id = preg_replace("/\<|\>|\"|\\\\|;/",'-',$source_id);
$SQLdate = preg_replace("/\<|\>|\"|\\\\|;/",'-',$SQLdate);
$state = preg_replace("/\"|\\\\|;/",'-',$state);
$title = preg_replace("/\"|\\\\|;/",'-',$title);
# $uniqueid = preg_replace('/[^-_\.0-9a-zA-Z]/','',$uniqueid);
$user_custom_five = preg_replace("/\"|\\\\|;/",'-',$user_custom_five);
$user_custom_four = preg_replace("/\"|\\\\|;/",'-',$user_custom_four);
$user_custom_one = preg_replace("/\"|\\\\|;/",'-',$user_custom_one);
$user_custom_three = preg_replace("/\"|\\\\|;/",'-',$user_custom_three);
$user_custom_two = preg_replace("/\"|\\\\|;/",'-',$user_custom_two);
$user_group = preg_replace("/\<|\>|\"|\\\\|;/",'-',$user_group);
$vendor_id = preg_replace("/\"|\\\\|;/",'-',$vendor_id);
$vendor_lead_code = preg_replace("/\"|\\\\|;/",'-',$vendor_lead_code);
$web_vars = preg_replace("/\<|\>|\'|\"|\\\\|;/",'-',$web_vars);
$xfercallid = preg_replace("/\<|\>|\"|\\\\|;/",'-',$xfercallid);
# $user_group_script=preg_replace("/[^-_0-9a-zA-Z]/","",$user_group_script);

if ($non_latin < 1)
	{
	$user=preg_replace("/[^-_0-9a-zA-Z]/","",$user);
	$pass=preg_replace("/[^-\.\+\/\=_0-9a-zA-Z]/","",$pass);
	$orig_pass=preg_replace("/[^-_0-9a-zA-Z]/","",$orig_pass);
	$campaign = preg_replace('/[^-_0-9a-zA-Z]/','',$campaign);
	$group = preg_replace('/[^-_0-9a-zA-Z]/','',$group);
	$session_name=preg_replace("/[^-_0-9a-zA-Z]/","",$session_name);
	$LOGINvarONE=preg_replace("/[^-_0-9a-zA-Z]/","",$LOGINvarONE);
	$LOGINvarTWO=preg_replace("/[^-_0-9a-zA-Z]/","",$LOGINvarTWO);
	$LOGINvarTHREE=preg_replace("/[^-_0-9a-zA-Z]/","",$LOGINvarTHREE);
	$LOGINvarFOUR=preg_replace("/[^-_0-9a-zA-Z]/","",$LOGINvarFOUR);
	$LOGINvarFIVE=preg_replace("/[^-_0-9a-zA-Z]/","",$LOGINvarFIVE);
	$SCRIPTcamp_script = preg_replace("/[^-_0-9a-zA-Z]/",'',$SCRIPTcamp_script);
	$SCRIPTin_script = preg_replace("/[^-_0-9a-zA-Z]/",'',$SCRIPTin_script);
	$agent_email = preg_replace("/[^-\.\:\/\@\_0-9a-zA-Z]/",'-',$agent_email);
	$CF_uses_custom_fields = preg_replace("/[^-_0-9a-zA-Z]/",'-',$CF_uses_custom_fields);
	$did_id = preg_replace("/[^-_0-9a-zA-Z]/",'-',$did_id);
	$did_extension = preg_replace("/[^-_0-9a-zA-Z]/",'-',$did_extension);
	$did_pattern = preg_replace("/[^:\+\*\#\.\_0-9a-zA-Z]/",'-',$did_pattern);
	$did_description = preg_replace("/[^- \.\,\_0-9a-zA-Z]/",'-',$did_description);
	$xfercallid = preg_replace("/[^-_0-9a-zA-Z]/",'-',$xfercallid);
	$agent_log_id = preg_replace("/[^-_0-9a-zA-Z]/",'-',$agent_log_id);
	$user_group = preg_replace("/[^-_0-9a-zA-Z]/",'-',$user_group);
#	$called_count = preg_replace("/[^-_0-9a-zA-Z]/",'-',$called_count);
	$script_override = preg_replace("/[^-_0-9a-zA-Z]/",'-',$script_override);
	$entry_date = preg_replace("/[^- \.\:\,\_0-9a-zA-Z]/",'-',$entry_date);
	$did_custom_one = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$did_custom_one);
	$did_custom_two = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$did_custom_two);
	$did_custom_three = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$did_custom_three);
	$did_custom_four = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$did_custom_four);
	$did_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$did_custom_five );
	$UGscript_id = preg_replace("/[^-_0-9a-zA-Z]/",'-',$UGscript_id);
	$camp_custom_one = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_one);
	$camp_custom_two = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_two);
	$camp_custom_three = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_three);
	$camp_custom_four = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_four);
	$camp_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_five );
	$ig_custom_one = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_one);
	$ig_custom_two = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_two);
	$ig_custom_three = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_three);
	$ig_custom_four = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_four);
	$ig_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_five );
	$camp_custom_six = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_six);
	$camp_custom_seven = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_seven);
	$camp_custom_eight = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_eight);
	$camp_custom_nine = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_nine);
	$camp_custom_ten  = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$camp_custom_ten );
	$ig_custom_six = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_six);
	$ig_custom_seven = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_seven);
	$ig_custom_eight = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_eight);
	$ig_custom_nine = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_nine);
	$ig_custom_ten  = preg_replace('/[^- \.\:\/\@\_0-9a-zA-Z]/','-',$ig_custom_ten );
	$inOUT=preg_replace("/[^-_0-9a-zA-Z]/","",$inOUT);
	$script_span=preg_replace("/[^-_0-9a-zA-Z]/","",$script_span);
	$uniqueid = preg_replace('/[^-_\.0-9a-zA-Z]/','',$uniqueid);
	$user_group_script=preg_replace("/[^-_0-9a-zA-Z]/","",$user_group_script);
	}
else
	{
	$user = preg_replace('/[^-_0-9\p{L}]/u','',$user);
	$pass = preg_replace('/[^-\.\+\/\=_0-9\p{L}]/u','',$pass);
	$orig_pass = preg_replace('/[^-_0-9\p{L}]/u','',$orig_pass);
	$campaign = preg_replace('/[^-_0-9\p{L}]/u','',$campaign);
	$group = preg_replace('/[^-_0-9\p{L}]/u','',$group);
	$session_name=preg_replace("/[^-_0-9\p{L}]/u","",$session_name);
	$LOGINvarONE=preg_replace("/[^-_0-9\p{L}]/u","",$LOGINvarONE);
	$LOGINvarTWO=preg_replace("/[^-_0-9\p{L}]/u","",$LOGINvarTWO);
	$LOGINvarTHREE=preg_replace("/[^-_0-9\p{L}]/u","",$LOGINvarTHREE);
	$LOGINvarFOUR=preg_replace("/[^-_0-9\p{L}]/u","",$LOGINvarFOUR);
	$LOGINvarFIVE=preg_replace("/[^-_0-9\p{L}]/u","",$LOGINvarFIVE);
	$SCRIPTcamp_script = preg_replace("/[^-_0-9\p{L}]/u",'',$SCRIPTcamp_script);
	$SCRIPTin_script = preg_replace("/[^-_0-9\p{L}]/u",'',$SCRIPTin_script);
	$agent_email = preg_replace("/[^-\.\:\/\@\_0-9\p{L}]/u",'-',$agent_email);
	$CF_uses_custom_fields = preg_replace("/[^-_0-9\p{L}]/u",'-',$CF_uses_custom_fields);
	$did_id = preg_replace("/[^-_0-9\p{L}]/u",'-',$did_id);
	$did_extension = preg_replace("/[^-_0-9\p{L}]/u",'-',$did_extension);
	$did_pattern = preg_replace("/[^:\+\*\#\.\_0-9\p{L}]/u",'-',$did_pattern);
	$did_description = preg_replace("/[^- \.\,\_0-9\p{L}]/u",'-',$did_description);
	$xfercallid = preg_replace("/[^-_0-9\p{L}]/u",'-',$xfercallid);
	$agent_log_id = preg_replace("/[^-_0-9\p{L}]/u",'-',$agent_log_id);
	$user_group = preg_replace("/[^-_0-9\p{L}]/u",'-',$user_group);
#	$called_count = preg_replace("/[^-_0-9\p{L}]/u",'-',$called_count);
	$script_override = preg_replace("/[^-_0-9\p{L}]/u",'-',$script_override);
	$entry_date = preg_replace("/[^- \.\:\,\_0-9\p{L}]/u",'-',$entry_date);
	$did_custom_one = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$did_custom_one);
	$did_custom_two = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$did_custom_two);
	$did_custom_three = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$did_custom_three);
	$did_custom_four = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$did_custom_four);
	$did_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$did_custom_five );
	$UGscript_id = preg_replace("/[^-_0-9\p{L}]/u",'-',$UGscript_id);
	$camp_custom_one = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_one);
	$camp_custom_two = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_two);
	$camp_custom_three = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_three);
	$camp_custom_four = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_four);
	$camp_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_five );
	$ig_custom_one = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_one);
	$ig_custom_two = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_two);
	$ig_custom_three = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_three);
	$ig_custom_four = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_four);
	$ig_custom_five  = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_five );
	$camp_custom_six = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_six);
	$camp_custom_seven = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_seven);
	$camp_custom_eight = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_eight);
	$camp_custom_nine = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_nine);
	$camp_custom_ten  = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$camp_custom_ten );
	$ig_custom_six = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_six);
	$ig_custom_seven = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_seven);
	$ig_custom_eight = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_eight);
	$ig_custom_nine = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_nine);
	$ig_custom_ten  = preg_replace('/[^- \.\:\/\@\_0-9\p{L}]/u','-',$ig_custom_ten );
	$inOUT=preg_replace("/[^-_0-9\p{L}]/u","",$inOUT);
	$script_span=preg_replace("/[^-_0-9\p{L}]/u","",$script_span);
	$uniqueid = preg_replace('/[^-_\.0-9\p{L}]/u','',$uniqueid);
	$user_group_script=preg_replace("/[^-_0-9\p{L}]/u","",$user_group_script);
	}

$auth=0;
$auth_message = user_authorization($user,$pass,'',0,1,0,0,'vdc_script_display');
if ($auth_message == 'GOOD')
	{$auth=1;}

if( (strlen($user)<2) or (strlen($pass)<2) or ($auth==0))
	{
	echo  _QXZ("Invalid Username/Password:")." |$user|$pass|$auth_message|\n";
	exit;
	}

if ($format=='debug')
	{
	echo "<html>\n";
	echo "<head>\n";
	echo "<!-- VERSION: $version     BUILD: $build    USER: $user   server_ip: $server_ip-->\n";
	echo "<title>"._QXZ("VICIdial Script Display Script");
	echo "</title>\n";
	echo "</head>\n";
	echo "<BODY BGCOLOR=white marginheight=0 marginwidth=0 leftmargin=0 topmargin=0>\n";
	}

if (strlen($SCRIPTin_script) < 1)
	{$call_script = $SCRIPTcamp_script;}
else
	{$call_script = $SCRIPTin_script;}

$ignore_list_script_override='N';
if ($inOUT == 'IN')
	{
	$stmt = "SELECT ignore_list_script_override FROM vicidial_inbound_groups where group_id='$group';";
	$rslt=mysql_to_mysqli($stmt, $link);
	if ($DB) {echo "$stmt\n";}
	$ilso_ct = mysqli_num_rows($rslt);
	if ($ilso_ct > 0)
		{
		$row=mysqli_fetch_row($rslt);
		$ignore_list_script_override =		$row[0];
		}
	if ($ignore_list_script_override=='Y')
		{$ignore_list_script=1;}
	}

if ($DB > 0) {echo "DEBUG: |$ignore_list_script|$script_span|$user_group_script|$UGscript_id|\n";}

if ( ($ignore_list_script < 1) and ($script_span != 'Script2Contents') and ( ($user_group_script != 'ENABLED') or (strlen($UGscript_id)<1) ) )
	{
#	$stmt="SELECT agent_script_override from vicidial_lists where list_id='$list_id';";
	$agent_script_override='';	
	$stmt="SELECT if('$inOUT'= 'IN',if(inbound_list_script_override is null or inbound_list_script_override='',agent_script_override,inbound_list_script_override),agent_script_override) from vicidial_lists where list_id='$list_id';";
	if ($DB) {echo "$stmt\n";}
	$rslt=mysql_to_mysqli($stmt, $link);
	if (mysqli_num_rows($rslt)>0)
		{
		$row=mysqli_fetch_row($rslt);
		$agent_script_override =		$row[0];
		}
	if (strlen($agent_script_override) > 0)
		{$call_script = $agent_script_override;}
	}

$list_name=''; $list_description='';
$stmt="SELECT list_name,list_description from vicidial_lists where list_id='$list_id';";
$rslt=mysql_to_mysqli($stmt, $link);
if (mysqli_num_rows($rslt)>0)
	{
	$row=mysqli_fetch_row($rslt);
	$list_name =			$row[0];
	$list_description =		$row[1];
	}

if (strlen($script_override)>1)
	{$call_script = $script_override;}

$stmt="SELECT script_name,script_text,script_color from vicidial_scripts where script_id='$call_script';";
$rslt=mysql_to_mysqli($stmt, $link);
if (mysqli_num_rows($rslt)>0)
	{
	$row=mysqli_fetch_row($rslt);
	$script_name =		$row[0];
	$script_text =		stripslashes($row[1]);
	$script_color =		$row[2];
	}
else
	{
	$script_name="";
	$script_text="";
	$script_color="";
	}

if (preg_match("/iframe\ssrc/i",$script_text))
	{
	$IFRAME=1;
	$user = preg_replace('/\s/i','+',$user);
	$pass = preg_replace('/\s/i','+',$orig_pass);

	if ($IFRAMEencode=='1')
		{
		$lead_id = urlencode(trim($lead_id));
		$vendor_id = urlencode(trim($vendor_id));
		$vendor_lead_code = urlencode(trim($vendor_lead_code));
		$list_id = urlencode(trim($list_id));
		$list_name = urlencode(trim($list_name));
		$list_description = urlencode(trim($list_description));
		$gmt_offset_now = urlencode(trim($gmt_offset_now));
		$phone_code = urlencode(trim($phone_code));
		$phone_number = urlencode(trim($phone_number));
		$title = urlencode(trim($title));
		$first_name = urlencode(trim($first_name));
		$middle_initial = urlencode(trim($middle_initial));
		$last_name = urlencode(trim($last_name));
		$address1 = urlencode(trim($address1));
		$address2 = urlencode(trim($address2));
		$address3 = urlencode(trim($address3));
		$city = urlencode(trim($city));
		$state = urlencode(trim($state));
		$province = urlencode(trim($province));
		$postal_code = urlencode(trim($postal_code));
		$country_code = urlencode(trim($country_code));
		$gender = urlencode(trim($gender));
		$date_of_birth = urlencode(trim($date_of_birth));
		$alt_phone = urlencode(trim($alt_phone));
		$email = urlencode(trim($email));
		$security_phrase = urlencode(trim($security_phrase));
		$comments = urlencode(trim($comments));
		$campaign = urlencode(trim($campaign));
		$phone_login = urlencode(trim($phone_login));
		$original_phone_login = urlencode(trim($original_phone_login));
		$phone_pass = urlencode(trim($phone_pass));
		$fronter = urlencode(trim($fronter));
		$closer = urlencode(trim($closer));
		$group = urlencode(trim($group));
		$channel_group = urlencode(trim($channel_group));
		$SQLdate = urlencode(trim($SQLdate));
		$epoch = urlencode(trim($epoch));
		$uniqueid = urlencode(trim($uniqueid));
		$customer_zap_channel = urlencode(trim($customer_zap_channel));
		$customer_server_ip = urlencode(trim($customer_server_ip));
		$server_ip = urlencode(trim($server_ip));
		$SIPexten = urlencode(trim($SIPexten));
		$session_id = urlencode(trim($session_id));
		$phone = urlencode(trim($phone));
		$parked_by = urlencode(trim($parked_by));
		$dispo = urlencode(trim($dispo));
		$dialed_number = urlencode(trim($dialed_number));
		$dialed_label = urlencode(trim($dialed_label));
		$source_id = urlencode(trim($source_id));
		$rank = urlencode(trim($rank));
		$owner = urlencode(trim($owner));
		$camp_script = urlencode(trim($camp_script));
		$in_script = urlencode(trim($in_script));
		$script_width = urlencode(trim($script_width));
		$script_height = urlencode(trim($script_height));
		$fullname = urlencode(trim($fullname));
		$agent_email = urlencode(trim($agent_email));
		$recording_filename = urlencode(trim($recording_filename));
		$recording_id = urlencode(trim($recording_id));
		$user_custom_one = urlencode(trim($user_custom_one));
		$user_custom_two = urlencode(trim($user_custom_two));
		$user_custom_three = urlencode(trim($user_custom_three));
		$user_custom_four = urlencode(trim($user_custom_four));
		$user_custom_five = urlencode(trim($user_custom_five));
		$camp_custom_one = urlencode(trim($camp_custom_one));
		$camp_custom_two = urlencode(trim($camp_custom_two));
		$camp_custom_three = urlencode(trim($camp_custom_three));
		$camp_custom_four = urlencode(trim($camp_custom_four));
		$camp_custom_five = urlencode(trim($camp_custom_five));
		$camp_custom_six = urlencode(trim($camp_custom_six));
		$camp_custom_seven = urlencode(trim($camp_custom_seven));
		$camp_custom_eight = urlencode(trim($camp_custom_eight));
		$camp_custom_nine = urlencode(trim($camp_custom_nine));
		$camp_custom_ten = urlencode(trim($camp_custom_ten));
		$preset_number_a = urlencode(trim($preset_number_a));
		$preset_number_b = urlencode(trim($preset_number_b));
		$preset_number_c = urlencode(trim($preset_number_c));
		$preset_number_d = urlencode(trim($preset_number_d));
		$preset_number_e = urlencode(trim($preset_number_e));
		$preset_number_f = urlencode(trim($preset_number_f));
		$preset_dtmf_a = urlencode(trim($preset_dtmf_a));
		$preset_dtmf_b = urlencode(trim($preset_dtmf_b));
		$did_id = urlencode(trim($did_id));
		$did_extension = urlencode(trim($did_extension));
		$did_pattern = urlencode(trim($did_pattern));
		$did_description = urlencode(trim($did_description));
		$called_count = urlencode(trim($called_count));
		$session_name = urlencode(trim($session_name));
		$entry_date = urlencode(trim($entry_date));
		$did_custom_one = urlencode(trim($did_custom_one));
		$did_custom_two = urlencode(trim($did_custom_two));
		$did_custom_three = urlencode(trim($did_custom_three));
		$did_custom_four = urlencode(trim($did_custom_four));
		$did_custom_five = urlencode(trim($did_custom_five));
		$ig_custom_one = urlencode(trim($ig_custom_one));
		$ig_custom_two = urlencode(trim($ig_custom_two));
		$ig_custom_three = urlencode(trim($ig_custom_three));
		$ig_custom_four = urlencode(trim($ig_custom_four));
		$ig_custom_five = urlencode(trim($ig_custom_five));
		$ig_custom_six = urlencode(trim($ig_custom_six));
		$ig_custom_seven = urlencode(trim($ig_custom_seven));
		$ig_custom_eight = urlencode(trim($ig_custom_eight));
		$ig_custom_nine = urlencode(trim($ig_custom_nine));
		$ig_custom_ten = urlencode(trim($ig_custom_ten));
		$web_vars = urlencode(trim($web_vars));
		}
	else
		{
		$lead_id = preg_replace('/\s/i','+',$lead_id);
		$vendor_id = preg_replace('/\s/i','+',$vendor_id);
		$vendor_lead_code = preg_replace('/\s/i','+',$vendor_lead_code);
		$list_id = preg_replace('/\s/i','+',$list_id);
		$list_name = preg_replace('/\s/i','+',$list_name);
		$list_description = preg_replace('/\s/i','+',$list_description);
		$gmt_offset_now = preg_replace('/\s/i','+',$gmt_offset_now);
		$phone_code = preg_replace('/\s/i','+',$phone_code);
		$phone_number = preg_replace('/\s/i','+',$phone_number);
		$title = preg_replace('/\s/i','+',$title);
		$first_name = preg_replace('/\s/i','+',$first_name);
		$middle_initial = preg_replace('/\s/i','+',$middle_initial);
		$last_name = preg_replace('/\s/i','+',$last_name);
		$address1 = preg_replace('/\s/i','+',$address1);
		$address2 = preg_replace('/\s/i','+',$address2);
		$address3 = preg_replace('/\s/i','+',$address3);
		$city = preg_replace('/\s/i','+',$city);
		$state = preg_replace('/\s/i','+',$state);
		$province = preg_replace('/\s/i','+',$province);
		$postal_code = preg_replace('/\s/i','+',$postal_code);
		$country_code = preg_replace('/\s/i','+',$country_code);
		$gender = preg_replace('/\s/i','+',$gender);
		$date_of_birth = preg_replace('/\s/i','+',$date_of_birth);
		$alt_phone = preg_replace('/\s/i','+',$alt_phone);
		$email = preg_replace('/\s/i','+',$email);
		$security_phrase = preg_replace('/\s/i','+',$security_phrase);
		$comments = preg_replace('/\s/i','+',$comments);
		$campaign = preg_replace('/\s/i','+',$campaign);
		$phone_login = preg_replace('/\s/i','+',$phone_login);
		$original_phone_login = preg_replace('/\s/i','+',$original_phone_login);
		$phone_pass = preg_replace('/\s/i','+',$phone_pass);
		$fronter = preg_replace('/\s/i','+',$fronter);
		$closer = preg_replace('/\s/i','+',$closer);
		$group = preg_replace('/\s/i','+',$group);
		$channel_group = preg_replace('/\s/i','+',$channel_group);
		$SQLdate = preg_replace('/\s/i','+',$SQLdate);
		$epoch = preg_replace('/\s/i','+',$epoch);
		$uniqueid = preg_replace('/\s/i','+',$uniqueid);
		$customer_zap_channel = preg_replace('/\s/i','+',$customer_zap_channel);
		$customer_server_ip = preg_replace('/\s/i','+',$customer_server_ip);
		$server_ip = preg_replace('/\s/i','+',$server_ip);
		$SIPexten = preg_replace('/\s/i','+',$SIPexten);
		$session_id = preg_replace('/\s/i','+',$session_id);
		$phone = preg_replace('/\s/i','+',$phone);
		$parked_by = preg_replace('/\s/i','+',$parked_by);
		$dispo = preg_replace('/\s/i','+',$dispo);
		$dialed_number = preg_replace('/\s/i','+',$dialed_number);
		$dialed_label = preg_replace('/\s/i','+',$dialed_label);
		$source_id = preg_replace('/\s/i','+',$source_id);
		$rank = preg_replace('/\s/i','+',$rank);
		$owner = preg_replace('/\s/i','+',$owner);
		$camp_script = preg_replace('/\s/i','+',$camp_script);
		$in_script = preg_replace('/\s/i','+',$in_script);
		$script_width = preg_replace('/\s/i','+',$script_width);
		$script_height = preg_replace('/\s/i','+',$script_height);
		$fullname = preg_replace('/\s/i','+',$fullname);
		$agent_email = preg_replace('/\s/i','+',$agent_email);
		$recording_filename = preg_replace('/\s/i','+',$recording_filename);
		$recording_id = preg_replace('/\s/i','+',$recording_id);
		$user_custom_one = preg_replace('/\s/i','+',$user_custom_one);
		$user_custom_two = preg_replace('/\s/i','+',$user_custom_two);
		$user_custom_three = preg_replace('/\s/i','+',$user_custom_three);
		$user_custom_four = preg_replace('/\s/i','+',$user_custom_four);
		$user_custom_five = preg_replace('/\s/i','+',$user_custom_five);
		$camp_custom_one = preg_replace('/\s/i','+',$camp_custom_one);
		$camp_custom_two = preg_replace('/\s/i','+',$camp_custom_two);
		$camp_custom_three = preg_replace('/\s/i','+',$camp_custom_three);
		$camp_custom_four = preg_replace('/\s/i','+',$camp_custom_four);
		$camp_custom_five = preg_replace('/\s/i','+',$camp_custom_five);
		$camp_custom_six = preg_replace('/\s/i','+',$camp_custom_six);
		$camp_custom_seven = preg_replace('/\s/i','+',$camp_custom_seven);
		$camp_custom_eight = preg_replace('/\s/i','+',$camp_custom_eight);
		$camp_custom_nine = preg_replace('/\s/i','+',$camp_custom_nine);
		$camp_custom_ten = preg_replace('/\s/i','+',$camp_custom_ten);
		$preset_number_a = preg_replace('/\s/i','+',$preset_number_a);
		$preset_number_b = preg_replace('/\s/i','+',$preset_number_b);
		$preset_number_c = preg_replace('/\s/i','+',$preset_number_c);
		$preset_number_d = preg_replace('/\s/i','+',$preset_number_d);
		$preset_number_e = preg_replace('/\s/i','+',$preset_number_e);
		$preset_number_f = preg_replace('/\s/i','+',$preset_number_f);
		$preset_dtmf_a = preg_replace('/\s/i','+',$preset_dtmf_a);
		$preset_dtmf_b = preg_replace('/\s/i','+',$preset_dtmf_b);
		$did_id = preg_replace('/\s/i','+',$did_id);
		$did_extension = preg_replace('/\s/i','+',$did_extension);
		$did_pattern = preg_replace('/\s/i','+',$did_pattern);
		$did_description = preg_replace('/\s/i','+',$did_description);
		$called_count = preg_replace('/\s/i','+',$called_count);
		$session_name = preg_replace('/\s/i','+',$session_name);
		$entry_date = preg_replace('/\s/i','+',$entry_date);
		$did_custom_one = preg_replace('/\s/i','+',$did_custom_one);
		$did_custom_two = preg_replace('/\s/i','+',$did_custom_two);
		$did_custom_three = preg_replace('/\s/i','+',$did_custom_three);
		$did_custom_four = preg_replace('/\s/i','+',$did_custom_four);
		$did_custom_five = preg_replace('/\s/i','+',$did_custom_five);
		$ig_custom_one = preg_replace('/\s/i','+',$ig_custom_one);
		$ig_custom_two = preg_replace('/\s/i','+',$ig_custom_two);
		$ig_custom_three = preg_replace('/\s/i','+',$ig_custom_three);
		$ig_custom_four = preg_replace('/\s/i','+',$ig_custom_four);
		$ig_custom_five = preg_replace('/\s/i','+',$ig_custom_five);
		$ig_custom_six = preg_replace('/\s/i','+',$ig_custom_six);
		$ig_custom_seven = preg_replace('/\s/i','+',$ig_custom_seven);
		$ig_custom_eight = preg_replace('/\s/i','+',$ig_custom_eight);
		$ig_custom_nine = preg_replace('/\s/i','+',$ig_custom_nine);
		$ig_custom_ten = preg_replace('/\s/i','+',$ig_custom_ten);
		$web_vars = preg_replace('/\s/i','+',$web_vars);
		}
	}

$script_text = preg_replace('/--A--lead_id--B--/i',"$lead_id",$script_text);
$script_text = preg_replace('/--A--vendor_id--B--/i',"$vendor_id",$script_text);
$script_text = preg_replace('/--A--vendor_lead_code--B--/i',"$vendor_lead_code",$script_text);
$script_text = preg_replace('/--A--list_id--B--/i',"$list_id",$script_text);
$script_text = preg_replace('/--A--list_name--B--/i',"$list_name",$script_text);
$script_text = preg_replace('/--A--list_description--B--/i',"$list_description",$script_text);
$script_text = preg_replace('/--A--gmt_offset_now--B--/i',"$gmt_offset_now",$script_text);
$script_text = preg_replace('/--A--phone_code--B--/i',"$phone_code",$script_text);
$script_text = preg_replace('/--A--phone_number--B--/i',"$phone_number",$script_text);
$script_text = preg_replace('/--A--title--B--/i',"$title",$script_text);
$script_text = preg_replace('/--A--first_name--B--/i',"$first_name",$script_text);
$script_text = preg_replace('/--A--middle_initial--B--/i',"$middle_initial",$script_text);
$script_text = preg_replace('/--A--last_name--B--/i',"$last_name",$script_text);
$script_text = preg_replace('/--A--address1--B--/i',"$address1",$script_text);
$script_text = preg_replace('/--A--address2--B--/i',"$address2",$script_text);
$script_text = preg_replace('/--A--address3--B--/i',"$address3",$script_text);
$script_text = preg_replace('/--A--city--B--/i',"$city",$script_text);
$script_text = preg_replace('/--A--state--B--/i',"$state",$script_text);
$script_text = preg_replace('/--A--province--B--/i',"$province",$script_text);
$script_text = preg_replace('/--A--postal_code--B--/i',"$postal_code",$script_text);
$script_text = preg_replace('/--A--country_code--B--/i',"$country_code",$script_text);
$script_text = preg_replace('/--A--gender--B--/i',"$gender",$script_text);
$script_text = preg_replace('/--A--date_of_birth--B--/i',"$date_of_birth",$script_text);
$script_text = preg_replace('/--A--alt_phone--B--/i',"$alt_phone",$script_text);
$script_text = preg_replace('/--A--email--B--/i',"$email",$script_text);
$script_text = preg_replace('/--A--security_phrase--B--/i',"$security_phrase",$script_text);
$script_text = preg_replace('/--A--comments--B--/i',"$comments",$script_text);
$script_text = preg_replace('/--A--user--B--/i',"$user",$script_text);
$script_text = preg_replace('/--A--pass--B--/i',"$pass",$script_text);
$script_text = preg_replace('/--A--campaign--B--/i',"$campaign",$script_text);
$script_text = preg_replace('/--A--phone_login--B--/i',"$phone_login",$script_text);
$script_text = preg_replace('/--A--original_phone_login--B--/i',"$original_phone_login",$script_text);
$script_text = preg_replace('/--A--phone_pass--B--/i',"$phone_pass",$script_text);
$script_text = preg_replace('/--A--fronter--B--/i',"$fronter",$script_text);
$script_text = preg_replace('/--A--closer--B--/i',"$closer",$script_text);
$script_text = preg_replace('/--A--group--B--/i',"$group",$script_text);
$script_text = preg_replace('/--A--channel_group--B--/i',"$channel_group",$script_text);
$script_text = preg_replace('/--A--SQLdate--B--/i',"$SQLdate",$script_text);
$script_text = preg_replace('/--A--epoch--B--/i',"$epoch",$script_text);
$script_text = preg_replace('/--A--uniqueid--B--/i',"$uniqueid",$script_text);
$script_text = preg_replace('/--A--customer_zap_channel--B--/i',"$customer_zap_channel",$script_text);
$script_text = preg_replace('/--A--customer_server_ip--B--/i',"$customer_server_ip",$script_text);
$script_text = preg_replace('/--A--server_ip--B--/i',"$server_ip",$script_text);
$script_text = preg_replace('/--A--SIPexten--B--/i',"$SIPexten",$script_text);
$script_text = preg_replace('/--A--session_id--B--/i',"$session_id",$script_text);
$script_text = preg_replace('/--A--phone--B--/i',"$phone",$script_text);
$script_text = preg_replace('/--A--parked_by--B--/i',"$parked_by",$script_text);
$script_text = preg_replace('/--A--dispo--B--/i',"$dispo",$script_text);
$script_text = preg_replace('/--A--dialed_number--B--/i',"$dialed_number",$script_text);
$script_text = preg_replace('/--A--dialed_label--B--/i',"$dialed_label",$script_text);
$script_text = preg_replace('/--A--source_id--B--/i',"$source_id",$script_text);
$script_text = preg_replace('/--A--rank--B--/i',"$rank",$script_text);
$script_text = preg_replace('/--A--owner--B--/i',"$owner",$script_text);
$script_text = preg_replace('/--A--camp_script--B--/i',"$SCRIPTcamp_script",$script_text);
$script_text = preg_replace('/--A--in_script--B--/i',"$SCRIPTin_script",$script_text);
$script_text = preg_replace('/--A--script_width--B--/i',"$script_width",$script_text);
$script_text = preg_replace('/--A--script_height--B--/i',"$script_height",$script_text);
$script_text = preg_replace('/--A--full_script_height--B--/i',"$full_script_height",$script_text);
$script_text = preg_replace('/--A--fullname--B--/i',"$fullname",$script_text);
$script_text = preg_replace('/--A--agent_email--B--/i',"$agent_email",$script_text);
$script_text = preg_replace('/--A--recording_filename--B--/i',"$recording_filename",$script_text);
$script_text = preg_replace('/--A--recording_id--B--/i',"$recording_id",$script_text);
$script_text = preg_replace('/--A--user_custom_one--B--/i',"$user_custom_one",$script_text);
$script_text = preg_replace('/--A--user_custom_two--B--/i',"$user_custom_two",$script_text);
$script_text = preg_replace('/--A--user_custom_three--B--/i',"$user_custom_three",$script_text);
$script_text = preg_replace('/--A--user_custom_four--B--/i',"$user_custom_four",$script_text);
$script_text = preg_replace('/--A--user_custom_five--B--/i',"$user_custom_five",$script_text);
$script_text = preg_replace('/--A--camp_custom_one--B--/i',"$camp_custom_one",$script_text);
$script_text = preg_replace('/--A--camp_custom_two--B--/i',"$camp_custom_two",$script_text);
$script_text = preg_replace('/--A--camp_custom_three--B--/i',"$camp_custom_three",$script_text);
$script_text = preg_replace('/--A--camp_custom_four--B--/i',"$camp_custom_four",$script_text);
$script_text = preg_replace('/--A--camp_custom_five--B--/i',"$camp_custom_five",$script_text);
$script_text = preg_replace('/--A--camp_custom_six--B--/i',"$camp_custom_six",$script_text);
$script_text = preg_replace('/--A--camp_custom_seven--B--/i',"$camp_custom_seven",$script_text);
$script_text = preg_replace('/--A--camp_custom_eight--B--/i',"$camp_custom_eight",$script_text);
$script_text = preg_replace('/--A--camp_custom_nine--B--/i',"$camp_custom_nine",$script_text);
$script_text = preg_replace('/--A--camp_custom_ten--B--/i',"$camp_custom_ten",$script_text);
$script_text = preg_replace('/--A--preset_number_a--B--/i',"$preset_number_a",$script_text);
$script_text = preg_replace('/--A--preset_number_b--B--/i',"$preset_number_b",$script_text);
$script_text = preg_replace('/--A--preset_number_c--B--/i',"$preset_number_c",$script_text);
$script_text = preg_replace('/--A--preset_number_d--B--/i',"$preset_number_d",$script_text);
$script_text = preg_replace('/--A--preset_number_e--B--/i',"$preset_number_e",$script_text);
$script_text = preg_replace('/--A--preset_number_f--B--/i',"$preset_number_f",$script_text);
$script_text = preg_replace('/--A--preset_dtmf_a--B--/i',"$preset_dtmf_a",$script_text);
$script_text = preg_replace('/--A--preset_dtmf_b--B--/i',"$preset_dtmf_b",$script_text);
$script_text = preg_replace('/--A--did_id--B--/i',"$did_id",$script_text);
$script_text = preg_replace('/--A--did_extension--B--/i',"$did_extension",$script_text);
$script_text = preg_replace('/--A--did_pattern--B--/i',"$did_pattern",$script_text);
$script_text = preg_replace('/--A--did_description--B--/i',"$did_description",$script_text);
$script_text = preg_replace('/--A--closecallid--B--/i',"$closecallid",$script_text);
$script_text = preg_replace('/--A--xfercallid--B--/i',"$xfercallid",$script_text);
$script_text = preg_replace('/--A--agent_log_id--B--/i',"$agent_log_id",$script_text);
$script_text = preg_replace('/--A--entry_list_id--B--/i',"$entry_list_id",$script_text);
$script_text = preg_replace('/--A--call_id--B--/i',"$call_id",$script_text);
$script_text = preg_replace('/--A--user_group--B--/i',"$user_group",$script_text);
$script_text = preg_replace('/--A--called_count--B--/i',"$called_count",$script_text);
$script_text = preg_replace('/--A--session_name--B--/i',"$session_name",$script_text);
$script_text = preg_replace('/--A--entry_date--B--/i',"$entry_date",$script_text);
$script_text = preg_replace('/--A--did_custom_one--B--/i',"$did_custom_one",$script_text);
$script_text = preg_replace('/--A--did_custom_two--B--/i',"$did_custom_two",$script_text);
$script_text = preg_replace('/--A--did_custom_three--B--/i',"$did_custom_three",$script_text);
$script_text = preg_replace('/--A--did_custom_four--B--/i',"$did_custom_four",$script_text);
$script_text = preg_replace('/--A--did_custom_five--B--/i',"$did_custom_five",$script_text);
$script_text = preg_replace('/--A--ig_custom_one--B--/i',"$ig_custom_one",$script_text);
$script_text = preg_replace('/--A--ig_custom_two--B--/i',"$ig_custom_two",$script_text);
$script_text = preg_replace('/--A--ig_custom_three--B--/i',"$ig_custom_three",$script_text);
$script_text = preg_replace('/--A--ig_custom_four--B--/i',"$ig_custom_four",$script_text);
$script_text = preg_replace('/--A--ig_custom_five--B--/i',"$ig_custom_five",$script_text);
$script_text = preg_replace('/--A--ig_custom_six--B--/i',"$ig_custom_six",$script_text);
$script_text = preg_replace('/--A--ig_custom_seven--B--/i',"$ig_custom_seven",$script_text);
$script_text = preg_replace('/--A--ig_custom_eight--B--/i',"$ig_custom_eight",$script_text);
$script_text = preg_replace('/--A--ig_custom_nine--B--/i',"$ig_custom_nine",$script_text);
$script_text = preg_replace('/--A--ig_custom_ten--B--/i',"$ig_custom_ten",$script_text);
$script_text = preg_replace('/--A--LOGINvarONE--B--/i',"$LOGINvarONE",$script_text);
$script_text = preg_replace('/--A--LOGINvarTWO--B--/i',"$LOGINvarTWO",$script_text);
$script_text = preg_replace('/--A--LOGINvarTHREE--B--/i',"$LOGINvarTHREE",$script_text);
$script_text = preg_replace('/--A--LOGINvarFOUR--B--/i',"$LOGINvarFOUR",$script_text);
$script_text = preg_replace('/--A--LOGINvarFIVE--B--/i',"$LOGINvarFIVE",$script_text);
$script_text = preg_replace('/--A--web_vars--B--/i',"$web_vars",$script_text);
$script_text = preg_replace("/LOCALFQDN/",$FQDN,$script_text);

if ($CF_uses_custom_fields=='Y')
	{
	### find the names of all custom fields, if any
	$stmt = "SELECT field_label,field_type FROM vicidial_lists_fields where list_id='$entry_list_id' and field_type NOT IN('SCRIPT','DISPLAY') and field_label NOT IN('entry_date','vendor_lead_code','source_id','list_id','gmt_offset_now','called_since_last_reset','phone_code','phone_number','title','first_name','middle_initial','last_name','address1','address2','address3','city','state','province','postal_code','country_code','gender','date_of_birth','alt_phone','email','security_phrase','comments','called_count','last_local_call_time','rank','owner');";
	$rslt=mysql_to_mysqli($stmt, $link);
	if ($DB) {echo "$stmt\n";}
	$cffn_ct = mysqli_num_rows($rslt);
	$d=0;
	while ($cffn_ct > $d)
		{
		$row=mysqli_fetch_row($rslt);
		$field_name_id = $row[0];
		$field_name_tag = "--A--" . $field_name_id . "--B--";
		if (isset($_GET["$field_name_id"]))				{$form_field_value=$_GET["$field_name_id"];}
			elseif (isset($_POST["$field_name_id"]))	{$form_field_value=$_POST["$field_name_id"];}
		$script_text = preg_replace("/$field_name_tag/i","$form_field_value",$script_text);
			if ($DB) {echo "$d|$field_name_id|$field_name_tag|$form_field_value|<br>\n";}
		$d++;
		}
	}

$NOTESout='';
if (preg_match('/--A--TABLEper_call_notes--B--/i',$script_text))
	{
	### BEGIN Gather Call Log and notes ###
	if ($hide_call_log_info!='Y')
		{
		if ($search != 'logfirst')
			{$NOTESout .= _QXZ("CALL LOG FOR THIS LEAD:")."<br>\n";}
		$NOTESout .= "<TABLE CELLPADDING=0 CELLSPACING=1 BORDER=0>";
		$NOTESout .= "<TR>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:10px;font-family:sans-serif;\"><B> &nbsp; # &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("DATE/TIME")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("AGENT")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("LENGTH")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("STATUS")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("PHONE")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("CAMPAIGN")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("IN/OUT")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("ALT")." &nbsp; </font></TD>";
		$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\"><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("HANGUP")." &nbsp; </font></TD>";
	#	$NOTESout .= "</TR><TR>";
	#	$NOTESout .= "<TD BGCOLOR=\"#CCCCCC\" COLSPAN=9><font style=\"font-size:11px;font-family:sans-serif;\"><B> &nbsp; "._QXZ("FULL NAME")." &nbsp; </font></TD>";
		$NOTESout .= "</TR>";


		$stmt="SELECT start_epoch,call_date,campaign_id,length_in_sec,status,phone_code,phone_number,lead_id,term_reason,alt_dial,comments,uniqueid,user from vicidial_log where lead_id='$lead_id' order by call_date desc limit 10000;";
		$rslt=mysql_to_mysqli($stmt, $link);
		$out_logs_to_print = mysqli_num_rows($rslt);
		if ($format=='debug') {$NOTESout .= "|$out_logs_to_print|$stmt|";}

		$ALLsort = array();
		$ALLstart_epoch = array();
		$ALLcall_date = array();
		$ALLcampaign_id = array();
		$ALLlength_in_sec = array();
		$ALLstatus = array();
		$ALLphone_code = array();
		$ALLphone_number = array();
		$ALLlead_id = array();
		$ALLhangup_reason = array();
		$ALLalt_dial = array();
		$ALLuniqueid = array();
		$ALLuser = array();
		$ALLin_out = array();
		$Allcall_notes = array();
		$ALLemail = array();
		$Allcounter = array();
		$g=0;
		$u=0;
		while ($out_logs_to_print > $u) 
			{
			$row=mysqli_fetch_row($rslt);
			$ALLsort[$g] =			"$row[0]-----$g";
			$ALLstart_epoch[$g] =	$row[0];
			$ALLcall_date[$g] =		$row[1];
			$ALLcampaign_id[$g] =	$row[2];
			$ALLlength_in_sec[$g] =	$row[3];
			$ALLstatus[$g] =		$row[4];
			$ALLphone_code[$g] =	$row[5];
			$ALLphone_number[$g] =	$row[6];
			$ALLlead_id[$g] =		$row[7];
			$ALLhangup_reason[$g] =	$row[8];
			$ALLalt_dial[$g] =		$row[9];
			$ALLuniqueid[$g] =		$row[11];
			$ALLuser[$g] =			$row[12];
			$ALLin_out[$g] =		"OUT-AUTO";
			if ($row[10] == 'MANUAL') {$ALLin_out[$g] = "OUT-MANUAL";}

			$stmtA="SELECT call_notes FROM vicidial_call_notes WHERE lead_id='$ALLlead_id[$g]' and vicidial_id='$ALLuniqueid[$g]';";
			$rsltA=mysql_to_mysqli($stmtA, $link);
			$out_notes_to_print = mysqli_num_rows($rslt);
			if ($out_notes_to_print > 0)
				{
				$rowA=mysqli_fetch_row($rsltA);
				$Allcall_notes[$g] =	$rowA[0];
				if (strlen($Allcall_notes[$g]) > 0)
					{$Allcall_notes[$g] =	"<b>NOTES: </b> $Allcall_notes[$g]";}
				}
			$stmtA="SELECT full_name,email FROM vicidial_users WHERE user='$ALLuser[$g]';";
			$rsltA=mysql_to_mysqli($stmtA, $link);
			$users_to_print = mysqli_num_rows($rslt);
			if ($users_to_print > 0)
				{
				$rowA=mysqli_fetch_row($rsltA);
				$ALLuser[$g] .=	" - $rowA[0]";
				$ALLemail[$g] .=	$rowA[1];
				}

			$Allcounter[$g] =		$g;
			$g++;
			$u++;
			}

		$stmt="SELECT start_epoch,call_date,campaign_id,length_in_sec,status,phone_code,phone_number,lead_id,term_reason,queue_seconds,uniqueid,closecallid,user from vicidial_closer_log where lead_id='$lead_id' order by closecallid desc limit 10000;";
		$rslt=mysql_to_mysqli($stmt, $link);
		$in_logs_to_print = mysqli_num_rows($rslt);
		if ($format=='debug') {$NOTESout .= "|$in_logs_to_print|$stmt|";}

		$u=0;
		while ($in_logs_to_print > $u) 
			{
			$row=mysqli_fetch_row($rslt);
			$ALLsort[$g] =			"$row[0]-----$g";
			$ALLstart_epoch[$g] =	$row[0];
			$ALLcall_date[$g] =		$row[1];
			$ALLcampaign_id[$g] =	$row[2];
			$ALLlength_in_sec[$g] =	($row[3] - $row[9]);
			if ($ALLlength_in_sec[$g] < 0) {$ALLlength_in_sec[$g]=0;}
			$ALLstatus[$g] =		$row[4];
			$ALLphone_code[$g] =	$row[5];
			$ALLphone_number[$g] =	$row[6];
			$ALLlead_id[$g] =		$row[7];
			$ALLhangup_reason[$g] =	$row[8];
			$ALLuniqueid[$g] =		$row[10];
			$ALLclosecallid[$g] =	$row[11];
			$ALLuser[$g] =			$row[12];
			$ALLalt_dial[$g] =		"MAIN";
			$ALLin_out[$g] =		"IN";

			$stmtA="SELECT call_notes FROM vicidial_call_notes WHERE lead_id='$ALLlead_id[$g]' and vicidial_id='$ALLclosecallid[$g]';";
			$rsltA=mysql_to_mysqli($stmtA, $link);
			$in_notes_to_print = mysqli_num_rows($rslt);
			if ($in_notes_to_print > 0)
				{
				$rowA=mysqli_fetch_row($rsltA);
				$Allcall_notes[$g] =	$rowA[0];
				if (strlen($Allcall_notes[$g]) > 0)
					{$Allcall_notes[$g] =	"<b>"._QXZ("NOTES:")." </b> $Allcall_notes[$g]";}
				}
			$stmtA="SELECT full_name FROM vicidial_users WHERE user='$ALLuser[$g]';";
			$rsltA=mysql_to_mysqli($stmtA, $link);
			$users_to_print = mysqli_num_rows($rslt);
			if ($users_to_print > 0)
				{
				$rowA=mysqli_fetch_row($rsltA);
				$ALLuser[$g] .=	" - $rowA[0]";
				}

			$Allcounter[$g] =		$g;

			$g++;
			$u++;
			}

		if ($g > 0)
			{sort($ALLsort, SORT_NUMERIC);}
		else
			{$NOTESout .= "<tr bgcolor=white><td colspan=11 align=center>"._QXZ("No calls found")."</td></tr>";}

		$u=0;
		while ($g > $u) 
			{
			$sort_split = explode("-----",$ALLsort[$u]);
			$i = $sort_split[1];

			if (preg_match("/1$|3$|5$|7$|9$/i", $u))
				{$bgcolor='bgcolor="#B9CBFD"';} 
			else
				{$bgcolor='bgcolor="#9BB9FB"';}

			$phone_number_display = $ALLphone_number[$i];
			if ($disable_alter_custphone == 'HIDE')
				{$phone_number_display = 'XXXXXXXXXX';}

			$u++;
			$NOTESout .= "<tr $bgcolor>";
			$NOTESout .= "<td><font size=1>$u</td>";
			$NOTESout .= "<td align=right><font size=2>$ALLcall_date[$i]</td>";
			$NOTESout .= "<td align=right><font size=2> $ALLuser[$i]</td>\n";
			$NOTESout .= "<td align=right><font size=2> $ALLlength_in_sec[$i]</td>\n";
			$NOTESout .= "<td align=right><font size=2> $ALLstatus[$i]</td>\n";
			$NOTESout .= "<td align=right><font size=2> $ALLphone_code[$i] $phone_number_display </td>\n";
			$NOTESout .= "<td align=right><font size=2> $ALLcampaign_id[$i] </td>\n";
			$NOTESout .= "<td align=right><font size=2> "._QXZ("$ALLin_out[$i]")." </td>\n";
			$NOTESout .= "<td align=right><font size=2> "._QXZ("$ALLalt_dial[$i]")." </td>\n";
			$NOTESout .= "<td align=right><font size=2> "._QXZ("$ALLhangup_reason[$i]")." </td>\n";
			$NOTESout .= "</TR><TR>";
			$NOTESout .= "<td></td>";
			$NOTESout .= "<TD $bgcolor COLSPAN=9 align=left><font style=\"font-size:11px;font-family:sans-serif;\"> $Allcall_notes[$i] </font></TD>";
			$NOTESout .= "</tr>\n";
			}

		$NOTESout .= "</TABLE>";
		$NOTESout .= "<BR>";
		}
	### END Gather Call Log and notes ###
	}

$EMAILout='';
if ( (preg_match('/--A--EMAILinbound_message--B--/i',$script_text)) and (strlen($email_row_id) > 0) )
	{
	### BEGIN Gather inbound email message ###
	$stmtA="SELECT email_date,email_to,email_from,email_from_name,subject,message FROM vicidial_email_list WHERE email_row_id='$email_row_id';";
	$rsltA=mysql_to_mysqli($stmtA, $link);
	$out_email_to_print = mysqli_num_rows($rslt);
	if ($out_email_to_print > 0)
		{
		$rowA=mysqli_fetch_row($rsltA);
		$Eemail_date =			$rowA[0];
		$Eemail_to =			$rowA[1];
		$Eemail_from =			$rowA[2];
		$Eemail_from_name =		$rowA[3];
		$Esubject =				$rowA[4];
		$Emessage =				$rowA[5];

		$EMAILout .= "<table bgcolor=#999999 cellspacing=2 cellpadding=2><tr><td align=center colspan=2 bgcolor=white>"._QXZ("INBOUND EMAIL MESSAGE:").": </td></tr>";
		$EMAILout .= "<tr><td align=right bgcolor=white width=150>"._QXZ("Email Date").": </td><td align=left bgcolor=white>$Eemail_date</td></tr>";
		$EMAILout .= "<tr><td align=right bgcolor=white width=150>"._QXZ("Subject").": </td><td align=left bgcolor=white>$Esubject</td></tr>";
		$EMAILout .= "<tr><td align=right bgcolor=white width=150>"._QXZ("To").": </td><td align=left bgcolor=white>$Eemail_to</td></tr>";
		$EMAILout .= "<tr><td align=right bgcolor=white width=150>"._QXZ("From").": </td><td align=left bgcolor=white>$Eemail_from_name &lt;$Eemail_from&gt;</td></tr>";
		$EMAILout .= "<tr><td align=left colspan=2 bgcolor=white><font face='courier'>$Emessage</font></td></tr>";

		$att_stmt="SELECT * from inbound_email_attachments where email_row_id='$email_row_id'";
		$att_rslt=mysql_to_mysqli($att_stmt, $link);
		if (mysqli_num_rows($att_rslt)>0) 
			{
			$EMAILout.="<tr><td align=left valign=top colspan=2 bgcolor=white>"._QXZ("Attachments:")."<br><pre>";
			while($att_row=mysqli_fetch_array($att_rslt)) 
				{
				$EMAILout.="<LI><a href='./vdc_email_display.php?attachment_id=$att_row[attachment_id]&lead_id=$lead_id&user=$user&pass=$orig_pass' target='_blank'>$att_row[filename]</a>\n";
				}
			$EMAIL_form.="</pre></td></tr>";
			}

		$EMAILout .= "</table>";
		$EMAILout .= "<BR>";
		}
	### END Gather inbound email message ###
	}

$script_text = preg_replace("/\n/i","<BR>",$script_text);
$script_text = preg_replace('/--A--TABLEper_call_notes--B--/i',"$NOTESout",$script_text);
$script_text = preg_replace('/--A--EMAILinbound_message--B--/i',"$EMAILout",$script_text);
$manual_dial_code = "<a href=\"#\" onclick=\"NeWManuaLDiaLCalL('NO','','','','','YES');return false;\">" . _QXZ("MANUAL DIAL") ."</a>";
$script_text = preg_replace('/--A--MANUALDIALLINK--B--/i',$manual_dial_code,$script_text);
$script_text = stripslashes($script_text);


echo "<!-- IFRAME$IFRAME -->\n";
# echo "<!-- $script_id -->\n";  # Never used
if ( ( ($IFRAME < 1) and ($ScrollDIV > 0) ) or (preg_match("/IGNORENOSCROLL/i",$script_text)) )
	{
	echo "<TABLE WIDTH=$script_width border=0><TR><TD>";
	echo "<div class=\"scroll_script\" id=\"NewScriptContents\">";
	}
else
	{
	echo "<TABLE WIDTH=$script_width border=0 cellpadding=0 cellspacing=0><TR><TD>";
	}

if (strlen($script_override)< 1)
	{echo "<center><B>$script_name</B><BR></center>\n";}
echo "$script_text\n";
if ( ( ($IFRAME < 1) and ($ScrollDIV > 0) ) or (preg_match("/IGNORENOSCROLL/i",$script_text)) )
	{echo "</div>";}
echo "</TD></TR></TABLE>\n";

exit;

?>
