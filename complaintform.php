<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Complaint Form html & css</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <link rel="stylesheet" href="style3.css">
  <link rel="stylesheet" href="feedback form to email.js">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
          <div class="container feedback-form">
            <div class="feedback-img">
                <img src="complaint.jpg" alt="">
            </div>
            <form action="complaintdatabase.php" method="POST">
                
                <h2>We are here to Assist You</h2>
                <div class="heading1">
                    <h6>Please fill out the following form with your complaint. We will request your request and follow up with you as soon as possible.</h6>
                </div>
                <input type="hidden" name="access_key" value="81ff107e-642a-455a-875d-416163e88e50">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" name="u_name" class="form-control" placeholder="Your Name">
                        </div>
                       
                    <div class="form-group">
                        <input type="text" name="phno" class="form-control" placeholder="Your Phone Number">
                    </div>
                    <p><h6><b>Please write your problem or Suggestion</b></h6></p>
                    <textarea name="u_message"  class="form-control" placeholder="You Message or Suggestion" style="width: 600px;height: 150px;margin-bottom: 8px;"></textarea>
                     <div class="form-group">
                        <input type="submit" name="btnsubmit" class="btnFeedback" value="Submit" sytle="outline: none;">
                     </div>
                    </div>
                <div class="col-md-6">
                    <div class="form-group">
                     <input type="text" name="TxtEmail" class="form-control" placeholder="Enter Email Address">
                    
                    </div>
                   
                </div>
                </div>
            </form>
          </div>
          
  </body>
</html>