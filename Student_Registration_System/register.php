<?php
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
if($_SERVER["REQUEST_METHOD"]!=="POST"){header("Location: index.php");exit;}
$name=trim($_POST["full_name"]??""); $usn=strtoupper(trim($_POST["usn"]??"")); $email=trim($_POST["email"]??""); $phone=trim($_POST["phone"]??""); $course=trim($_POST["course"]??""); $semester=trim($_POST["semester"]??""); $gender=trim($_POST["gender"]??"")?: "Not specified"; $dob=trim($_POST["dob"]??"")?: "Not provided"; $address=trim($_POST["address"]??"");
$errors=[];
if($name===""||strlen($name)>100)$errors[]="Enter a valid name.";
if($usn===""||strlen($usn)>30)$errors[]="Enter a valid USN / Student ID.";
if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]="Enter a valid email address.";
if(!preg_match('/^[0-9]{10}$/',$phone))$errors[]="Phone number must contain exactly 10 digits.";
if($course==="")$errors[]="Select a course."; if($semester==="")$errors[]="Select a semester."; if($address==="")$errors[]="Enter your address."; if(!isset($_POST["confirm"]))$errors[]="Confirm that your details are correct.";
$dataFile=__DIR__."/data/registrations.json"; $students=[];
if(file_exists($dataFile)){ $old=json_decode(file_get_contents($dataFile),true); if(is_array($old))$students=$old; }
foreach($students as $old){if(strtoupper($old["usn"]??"")===$usn){$errors[]="This USN / Student ID is already registered.";break;}}
if(!$errors){
$student=["id"=>uniqid("STU"),"full_name"=>$name,"usn"=>$usn,"email"=>$email,"phone"=>$phone,"course"=>$course,"semester"=>$semester,"gender"=>$gender,"dob"=>$dob,"address"=>$address,"registered_at"=>date("d M Y, h:i A")];
array_unshift($students,$student);
if(file_put_contents($dataFile,json_encode($students,JSON_PRETTY_PRINT),LOCK_EX)===false)$errors[]="Could not save. Check write permission for the data folder.";
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration Result</title><link rel="stylesheet" href="assets/style.css"><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script defer src="assets/script.js"></script></head><body><header><div class="wrap nav"><a class="brand" href="index.php">Campus<span>Connect</span></a><nav><a href="index.php">Register</a><a href="students.php">Registered Students</a></nav></div></header><main class="wrap page result"><section class="card">
<?php if($errors): ?><div class="status error">!</div><small>PLEASE CHECK</small><h1>Registration not completed</h1><ul class="errors"><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul><a class="btn" href="index.php">Go back to form</a>
<?php else: ?><div class="status">✓</div><small>REGISTRATION COMPLETE</small><h1>Registration Successful!</h1><p class="sub">Your details have been saved successfully.</p><div class="record"><div class="recordhead"><div><small>STUDENT RECORD</small><h2><?=e($student["full_name"])?></h2></div><b>Registered</b></div><div class="details">
<?php foreach(["Registration ID"=>"id","USN / Student ID"=>"usn","Email"=>"email","Phone"=>"phone","Course"=>"course","Semester"=>"semester","Gender"=>"gender","Date of Birth"=>"dob","Address"=>"address","Registration Date"=>"registered_at"] as $label=>$key):?><div><span><?=e($label)?></span><strong><?=nl2br(e($student[$key]))?></strong></div><?php endforeach;?>
</div></div><div class="actions"><button class="btn secondary" onclick="window.print()">Print Details</button><a class="btn" href="index.php">Register Another Student</a><a class="plain" href="students.php">View All Students →</a></div><?php endif;?></section></main><footer><div class="wrap">© <span class="year"></span> CampusConnect</div></footer></body></html>