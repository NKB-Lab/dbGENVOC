<?php
#!/usr/bin/env bash
$name="san";
$email="sanchari06@gmail.com"; $designation="jkgkjw";$affiliation="cbhged";$phone="2223345361";
/*$research="

dfgf &^%&*% 
127381
fhgi

fsdl;gj45690n 
ajt;iurkhF4>
otrsop
''9(1tuyo
@%&*}}]])(
[]u
ghfdhfjk


";*/
$research=" 
Although genome exome data are largely
available, the retrieving clinically potential
data is still nascent. The purpose of our
project is to develop validate an end-to-
end pipeline that will be of use for cancer
researchers. To build this application we
would require to understand the pattern of
structural variants, copy number, somatic
mutation and other variations across cancer
types. The controlled data from ICGC will
help us in better experimenting and
enhancing of the same. The data will also be
used for validating the application once its is
completely built.";


/*
$research="Research proposal


Can we develop AI-based classification models for Oral Cancer datasets, based on integration of heterogenous oral cancer sequence datasets?
";
 */
/*$arr = array($name, $email, $designation,$affiliation,$phone,$research);
$json = json_encode($arr);
echo "$json";
*/
$myObj = new stdClass();
$myObj->username = $name;
$myObj->email = $email;
$myObj->designation = $designation;
$myObj->affiliation = $affiliation;
$myObj->phone = $phone;
$myObj->research = $research;

$myJSON = json_encode($myObj);

#echo $myJSON;

#$obj = json_decode($myJSON);
/*
echo "\n $obj->username \n";
echo "\n $obj->email \n";
echo "\n $obj->designation \n";
echo "\n $obj->affiliation \n";
echo "\n $obj->phone \n";
echo "\n $obj->research \n";
 */
#shell_exec("python3 /home/sanchari/only_mail_service/send_mail_daco.py --message '{\"username\": \"$name\", \"email\": \"$email\", \"designation\": \"$designation\", \"affiliation\": \"$affiliation\", \"phone\": \"$phone\", \"research\": \"$research\"}'");
#!/bin/sh

shell_exec("python3 /home/sanchari/only_mail_service/dacosendmail.py --message '$myJSON'");
#shell_exec("./test.sh $myJSON");


#shell_exec("python3 /home/sanchari/only_mail_service/send_mail25aug.py --message '{\"message\": \"\", \"email\": \"$obj->email\"}'");
shell_exec("python3 /home/sanchari/only_mail_service/sendmail27Sep.py --message '{\"message\": \"\", \"email\": \"$email\"}'");

?>
