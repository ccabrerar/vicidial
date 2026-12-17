<?php 
# reset_agent_pass.php
# 
# Copyright (C) 2026  Matt Florell <vicidial@gmail.com>    LICENSE: AGPLv2
#
# A script for setting a temporary password for an agent and make them change it on login.
# Only works on users with a user level of 6 or less and are active
#
#
# NOTE: It is required that you add a Settings Container with the ID of 'AGENT_RESET_OPTIONS' for this utility to work
#
# Contents of the Settings Container:
# RESET_USER_GROUPS=>105500,553101,553102,155110
# RESET_PASSWORD=>321reset
#
# CHANGES
# 201020-2305 - First build
# 220124-2250 - Changed to allow user_level 7 users with the proper permissions to use this page
# 220223-0828 - Added allow_web_debug system setting
# 261217-1234 - Fixed the following security issues:
#	- allowed password reset on admin accounts
#	- actual update bypassed security checks
#	- settings container was not filtered for invalid characters
#	- RESET_USER_GROUPS could contain user groups the logged in user isnt allowed to modify
#	- user permissions checks were reversed
#	- language settings could be used to guess user accounts
#	- removed DB replication code as this is not a report and could break replication
#	- restricted tool to only active users
#	- changed results message to indicate with an update failed

$startMS = microtime();

$report_name='Reset Agent Pass';

require("dbconnect_mysqli.php");
require("functions.php");

$PHP_AUTH_USER=$_SERVER['PHP_AUTH_USER'];
$PHP_AUTH_PW=$_SERVER['PHP_AUTH_PW'];
$PHP_SELF=$_SERVER['PHP_SELF'];
$PHP_SELF = preg_replace('/\.php.*/i','.php',$PHP_SELF);
$ip = getenv("REMOTE_ADDR");
if (isset($_GET["DB"]))					{$DB=$_GET["DB"];}
	elseif (isset($_POST["DB"]))		{$DB=$_POST["DB"];}
if (isset($_GET["group"]))				{$group=$_GET["group"];}
	elseif (isset($_POST["group"]))		{$group=$_POST["group"];}
if (isset($_GET["reset_agent"]))			{$reset_agent=$_GET["reset_agent"];}
	elseif (isset($_POST["reset_agent"]))	{$reset_agent=$_POST["reset_agent"];}
if (isset($_GET["submit"]))				{$submit=$_GET["submit"];}
	elseif (isset($_POST["submit"]))	{$submit=$_POST["submit"];}
if (isset($_GET["SUBMIT"]))				{$SUBMIT=$_GET["SUBMIT"];}
	elseif (isset($_POST["SUBMIT"]))	{$SUBMIT=$_POST["SUBMIT"];}

$DB=preg_replace("/[^0-9a-zA-Z]/","",$DB);

#############################################
##### START SYSTEM_SETTINGS LOOKUP #####
$stmt = "SELECT use_non_latin, webroot_writable, outbound_autodial_active, user_territories_active, enable_languages, language_method, pass_hash_enabled, allow_web_debug FROM system_settings;";
$rslt=mysql_to_mysqli($stmt, $link);
#if ($DB) {echo "$stmt\n";}
$qm_conf_ct = mysqli_num_rows($rslt);
if ($qm_conf_ct > 0)
	{
	$row=mysqli_fetch_row($rslt);
	$non_latin =					$row[0];
	$webroot_writable =				$row[1];
	$SSoutbound_autodial_active =	$row[2];
	$user_territories_active =		$row[3];
	$SSenable_languages =			$row[4];
	$SSlanguage_method =			$row[5];
	$SSpass_hash_enabled =			$row[6];
	$SSallow_web_debug =			$row[7];
	}
if ($SSallow_web_debug < 1) {$DB=0;}
##### END SETTINGS LOOKUP #####
###########################################

$group = preg_replace('/[^-_0-9a-zA-Z]/', '', $group);
$submit = preg_replace('/[^-_0-9a-zA-Z]/', '', $submit);
$SUBMIT = preg_replace('/[^-_0-9a-zA-Z]/', '', $SUBMIT);

if ($non_latin < 1)
	{
	$PHP_AUTH_USER = preg_replace('/[^-_0-9a-zA-Z]/', '', $PHP_AUTH_USER);
	$PHP_AUTH_PW = preg_replace('/[^-_0-9a-zA-Z]/', '', $PHP_AUTH_PW);
	$reset_agent = preg_replace('/[^-_0-9a-zA-Z]/', '', $reset_agent);
	}
else
	{
	$PHP_AUTH_USER = preg_replace('/[^-_0-9\p{L}]/u', '', $PHP_AUTH_USER);
	$PHP_AUTH_PW = preg_replace('/[^-_0-9\p{L}]/u', '', $PHP_AUTH_PW);
	$reset_agent = preg_replace('/[^-_0-9\p{L}]/u',"",$reset_agent);
	}

$auth=0;
$auth_message = user_authorization($PHP_AUTH_USER,$PHP_AUTH_PW,'REPORTS',1,0);
if ($auth_message == 'GOOD')
        {$auth=1;}

if ( $auth <= 0 )
	{
	$VDdisplayMESSAGE = _QXZ("Login incorrect, please try again");
	if ($auth_message == 'LOCK')
		{
		$VDdisplayMESSAGE = _QXZ("Too many login attempts, try again in 15 minutes");
		Header ("Content-type: text/html; charset=utf-8");
		echo "$VDdisplayMESSAGE: |$PHP_AUTH_USER|$auth_message|\n";
		exit;
		}
	if ($auth_message == 'IPBLOCK')
		{
		$VDdisplayMESSAGE = _QXZ("Your IP Address is not allowed") . ": $ip";
		Header ("Content-type: text/html; charset=utf-8");
		echo "$VDdisplayMESSAGE: |$PHP_AUTH_USER|$auth_message|\n";
		exit;
		}
	Header("WWW-Authenticate: Basic realm=\"CONTACT-CENTER-ADMIN\"");
	Header("HTTP/1.0 401 Unauthorized");
	echo "$VDdisplayMESSAGE: |$PHP_AUTH_USER|$PHP_AUTH_PW|$auth_message|\n";
	exit;
	}

# get the user's language settings before displaying any errors
$VUselected_language = '';
$LOGuser_group = '';
$LOGuser_level = 0;
$LOGview_reports = 0;
$LOGmodify_users = 0;
$stmt="SELECT selected_language, user_level, user_group, view_reports, modify_users FROM vicidial_users WHERE user='$PHP_AUTH_USER';";
if ($DB) {echo "|$stmt|\n";}
$rslt = mysql_to_mysqli($stmt, $link);
$num_rows = mysqli_num_rows($rslt);
if ($num_rows > 0)
	{
	$row = mysqli_fetch_row($rslt);
	$VUselected_language =  $row[0];
	$LOGuser_level =           $row[1];
	$LOGuser_group =           $row[2];
	$LOGview_reports =         $row[3];
	$LOGmodify_users =         $row[4];
	}

if ($LOGuser_level <= 6)
	{
	Header ("Content-type: text/html; charset=utf-8");
	echo _QXZ("You must have a user level greater than 6 to use this tool").": |$PHP_AUTH_USER|\n";
	exit;
	}

if ($LOGview_reports < 1)
	{
	Header ("Content-type: text/html; charset=utf-8");
	echo _QXZ("You do not have permissions to view reports").": |$PHP_AUTH_USER|\n";
	exit;
	}

if ($LOGmodify_users < 1)
	{
	Header ("Content-type: text/html; charset=utf-8");
	echo _QXZ("You do not have permissions to modify users").": |$PHP_AUTH_USER|\n";
	exit;
	}

$stmt="SELECT reports_header_override, admin_home_url, admin_viewable_groups FROM vicidial_user_groups WHERE user_group='$LOGuser_group';";
$rslt=mysql_to_mysqli($stmt, $link);
$row=mysqli_fetch_row($rslt);
$LOGreports_header_override	=	$row[0];
$LOGadmin_home_url =			$row[1];
$admin_viewable_groups =		$row[2];
if (strlen($LOGadmin_home_url) > 5) {$SSadmin_home_url = $LOGadmin_home_url;}

$admin_viewable_groups_ary = [];
if ($admin_viewable_groups == '---ALL---')
	{
	$stmt="SELECT user_group FROM vicidial_user_groups;";
	$rslt=mysql_to_mysqli($stmt, $link);
	while ($row = $rslt->fetch_row()) 
		{
		$admin_viewable_groups_ary[] = $row[0];
		}
	}
else
	{
	$admin_viewable_groups_ary = explode(" ",$admin_viewable_groups);
	}

##### BEGIN log visit to the vicidial_report_log table #####
$LOGip = getenv("REMOTE_ADDR");
$LOGbrowser = getenv("HTTP_USER_AGENT");
$LOGscript_name = getenv("SCRIPT_NAME");
$LOGserver_name = getenv("SERVER_NAME");
$LOGserver_port = getenv("SERVER_PORT");
$LOGrequest_uri = getenv("REQUEST_URI");
$LOGhttp_referer = getenv("HTTP_REFERER");
$LOGbrowser=preg_replace("/\'|\"|\\\\/","",$LOGbrowser);
$LOGrequest_uri=preg_replace("/\'|\"|\\\\/","",$LOGrequest_uri);
$LOGhttp_referer=preg_replace("/\'|\"|\\\\/","",$LOGhttp_referer);
if (preg_match("/443/i",$LOGserver_port)) {$HTTPprotocol = 'https://';}
  else {$HTTPprotocol = 'http://';}
if (($LOGserver_port == '80') or ($LOGserver_port == '443') ) {$LOGserver_port='';}
else {$LOGserver_port = ":$LOGserver_port";}
$LOGfull_url = "$HTTPprotocol$LOGserver_name$LOGserver_port$LOGrequest_uri";

$LOGhostname = php_uname('n');
if (strlen($LOGhostname)<1) {$LOGhostname='X';}
if (strlen($LOGserver_name)<1) {$LOGserver_name='X';}

$stmt="SELECT webserver_id FROM vicidial_webservers WHERE webserver='$LOGserver_name' AND hostname='$LOGhostname' LIMIT 1;";
$rslt=mysql_to_mysqli($stmt, $link);
if ($DB) {echo "$stmt\n";}
$webserver_id_ct = mysqli_num_rows($rslt);
if ($webserver_id_ct > 0)
	{
	$row=mysqli_fetch_row($rslt);
	$webserver_id = $row[0];
	}
else
	{
	##### insert webserver entry
	$stmt="INSERT INTO vicidial_webservers (webserver,hostname) VALUES('$LOGserver_name','$LOGhostname');";
	if ($DB) {echo "$stmt\n";}
	$rslt=mysql_to_mysqli($stmt, $link);
	$affected_rows = mysqli_affected_rows($link);
	$webserver_id = mysqli_insert_id($link);
	}

$stmt="INSERT INTO vicidial_report_log SET event_date=NOW(), user='$PHP_AUTH_USER', ip_address='$LOGip', report_name='$report_name', browser='$LOGbrowser', referer='$LOGhttp_referer', notes='$LOGserver_name:$LOGserver_port $LOGscript_name', url='$LOGfull_url', webserver='$webserver_id';";
if ($DB) {echo "|$stmt|\n";}
$rslt=mysql_to_mysqli($stmt, $link);
$report_log_id = mysqli_insert_id($link);
##### END log visit to the vicidial_report_log table #####

$NOW_DATE = date("Y-m-d");
$NOW_TIME = date("Y-m-d H:i:s");
$FILEDATE = date("YmdHis");

$STARTtime = date("U");

?>

<HTML>
<HEAD>
<STYLE type="text/css">
<!--
   .green {color: white; background-color: green}
   .red {color: white; background-color: red}
   .blue {color: white; background-color: blue}
   .purple {color: white; background-color: purple}
-->
 </STYLE>

<?php 


echo "<META HTTP-EQUIV=\"Content-Type\" CONTENT=\"text/html; charset=utf-8\">\n";
echo "<TITLE>"._QXZ("Reset Agent Password")."</TITLE></HEAD><BODY BGCOLOR=WHITE marginheight=0 marginwidth=0 leftmargin=0 topmargin=0>\n";

$short_header=1;

require("admin_header.php");

$reset_user_groups='';

$stmt = "SELECT container_entry FROM vicidial_settings_containers where container_id='AGENT_RESET_OPTIONS';";
$rslt=mysql_to_mysqli($stmt, $link);
if ($DB) {echo "$stmt\n";}
$sc_ct = mysqli_num_rows($rslt);
if ($sc_ct > 0)
	{
	$row=mysqli_fetch_row($rslt);
	$container_entry =	$row[0];
	$container_ARY = explode("\n",$container_entry);
	$p=0;
	$reset_user_groups='';
	$reset_password='';
	$container_ct = count($container_ARY);
	while ($p <= $container_ct)
		{
		$line = $container_ARY[$p];
		$line = preg_replace("/\n|\r|\t|\#.*|;.*/",'',$line);
		if (preg_match("/^RESET_USER_GROUPS/",$line))
			{$reset_user_groups = $line;   $reset_user_groups = trim(preg_replace("/.*=>/",'',$reset_user_groups));}
		if (preg_match("/^RESET_PASSWORD/",$line))
			{$reset_password = $line;   $reset_password = trim(preg_replace("/.*=>/",'',$reset_password));}
		$p++;
		}
	}
else
	{
	echo _QXZ("ERROR: Required settings container is missing.")."\n";
	exit;
	}

if (strlen($reset_password) < 1) 
	{
	echo "ERROR: The RESET_PASSSWORD variable is not set in the AGENT_RESET_OPTIONS settings container\n";
	exit;
	}
if (strlen($reset_user_groups) < 1) 
	{
	echo "ERROR: The RESET_USER_GROUPS variable is not set in the AGENT_RESET_OPTIONS settings container\n";
	exit;
	}

# make sure the reset_password and reset_user_groups strings do not contain bad characters
if ( $non_latin < 1 )
	{
	if (preg_match('/[^-_0-9a-zA-Z]/', $reset_password) === 1)
		{
		echo "ERROR: RESET_PASSWORD in AGENT_RESET_OPTIONS settings container contains invalid characters for a password \n";
		exit;
		}
	if (preg_match('/[^-_,0-9a-zA-Z]/', $reset_user_groups) === 1)
		{
		echo "ERROR: RESET_USER_GROUPS in AGENT_RESET_OPTIONS settings container contains invalid characters for user_groups \n";
		exit;	
		}
	}
else
	{
	if (preg_match('/[^-_0-9\p{L}]/u', $reset_password) === 1)
		{
		echo "ERROR: RESET_PASSWORD in AGENT_RESET_OPTIONS settings container contains invalid characters for a password \n";
		exit;
		}
	if (preg_match('/[^-_,0-9\p{L}]/u', $reset_user_groups) === 1)
		{
		echo "ERROR: RESET_USER_GROUPS in AGENT_RESET_OPTIONS settings container contains invalid characters for user_groups \n";
		exit;	
		}
	}

if ($DB) {echo "DEBUG: |$reset_password|$reset_user_groups|\n";}

# build the reset_user_groups array from the intersection of the settings container and this users allowed user groups
if ($reset_user_groups == '---ALL---')
	{
	$reset_user_groups_ary = $admin_viewable_groups_ary;
	}
else
	{
	$reset_user_groups_ary = explode(",", $reset_user_groups);
	$reset_user_groups_ary = array_intersect( $reset_user_groups_ary, $admin_viewable_groups_ary );
	}

# create the user_groupsSQL from the reset_user_groups_ary
if ( empty( $reset_user_groups_ary ) )
	{
	echo "ERROR: You do not have the necessary user group permissions to change any of the RESET_USER_GROUPS in the AGENT_RESET_OPTIONS settings container.";
	exit;
	}
else
	{
	$user_group_csv = "'" . implode("', '", $reset_user_groups_ary) . "'";
	$user_groupSQL = " and user_group IN($user_group_csv)";
	}

error_log( "$user_groupSQL" );
if (strlen($reset_agent) < 1)
	{
	$users_menu="<option value=\"\">--- "._QXZ("SELECT AGENT HERE")." ---</option>\n";
	$stmt="SELECT user, full_name FROM vicidial_users WHERE user_level <= 6 $user_groupSQL AND active = 'Y' ORDER BY user;";
	$rslt=mysql_to_mysqli($stmt, $link);
	if ($DB) {echo "$stmt\n";}
	while ( $user_row = $rslt->fetch_row() )
		{
		$users_menu .= "<option value=\"$user_row[0]\">$user_row[0] - $user_row[1]</option>\n";
		}

	echo "<TABLE CELLPADDING=4 CELLSPACING=0><TR><TD>";
	echo "<FORM ACTION=\"$PHP_SELF\" METHOD=GET>\n";
	echo _QXZ("Reset Agent").": <SELECT SIZE=1 NAME=reset_agent>\n";
	echo "$users_menu";
	echo "</SELECT>\n";

	echo " &nbsp; &nbsp; \n";


	echo "<INPUT TYPE=SUBMIT NAME=SUBMIT VALUE='"._QXZ("SUBMIT")."'>\n";
	echo "</FORM>\n\n";

	echo "<PRE><FONT SIZE=2>\n\n";

	echo "\n\n";
	echo _QXZ("PLEASE SELECT AN AGENT AND CLICK SUBMIT")."\n";
	}

else
	{
	$new_pass1 = $reset_password;
	echo "<TABLE CELLPADDING=4 CELLSPACING=0><TR><TD>";

	echo _QXZ("RESET AGENT")." $reset_agent ";

	$LOGaffected_rows=0;
	$UPDATEaffected_rows=0;

	$pass_hash='';
	$pass_hashSQL='';
	if ($SSpass_hash_enabled > 0)
		{
		if (strlen($new_pass1) > 1)
			{
			$pass = preg_replace("/\'|\"|\\\\|;| /","",$new_pass1);
			$pass_hash = exec("../agc/bp.pl --pass=$pass");
			$pass_hash = preg_replace("/PHASH: |\n|\r|\t| /",'',$pass_hash);
			$pass_hashSQL = ",pass_hash='$pass_hash'";
			}
		$new_pass1='';
		}

	$stmt="UPDATE vicidial_users SET force_change_password='Y', pass='$new_pass1' $pass_hashSQL WHERE user_level <= 6 $user_groupSQL AND active = 'Y' AND user='$reset_agent';";
	$rslt=mysql_to_mysqli($stmt, $link);
	$UPDATEaffected_rows = mysqli_affected_rows($link);
	if ($DB) {echo "$UPDATEaffected_rows|$stmt|\n";}

	if ($UPDATEaffected_rows > 0)
		{
		### LOG INSERTION Admin Log Table ###
		$stmt="INSERT INTO vicidial_admin_log SET event_date='$NOW_TIME', user='$PHP_AUTH_USER', ip_address='$ip', event_section='USERS', event_type='MODIFY', record_id='$reset_agent', event_code='ADMIN RESET AGENT PASS', event_sql=\"\", event_notes='reset agent: $reset_agent   users updated: $UPDATEaffected_rows';";
		if ($DB) {echo "|$stmt|\n";}
		$rslt=mysql_to_mysqli($stmt, $link);

		echo _QXZ("SUCCESSFUL. Records updated").":  $UPDATEaffected_rows <br>\n";
		}
	else
		{
		echo _QXZ("ERROR. User not updated.").":  $UPDATEaffected_rows <br>\n";
		}

	echo "<a href=\"$PHP_SELF\">"._QXZ("Click here to go back to the reset agent pass screen")."</a> <br>\n";
	}

$endMS = microtime();
$startMSary = explode(" ",$startMS);
$endMSary = explode(" ",$endMS);
$runS = ($endMSary[0] - $startMSary[0]);
$runM = ($endMSary[1] - $startMSary[1]);
$TOTALrun = ($runS + $runM);

$stmt="UPDATE vicidial_report_log SET run_time='$TOTALrun' WHERE report_log_id='$report_log_id';";
if ($DB) {echo "|$stmt|\n";}
$rslt=mysql_to_mysqli($stmt, $link);

?>

</PRE>

</TD></TR></TABLE>

</BODY></HTML>
