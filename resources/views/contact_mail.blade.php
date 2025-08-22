<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
  <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #333333;">New Contact Message</h2>
    <p style="color: #333333;"><strong>Name:</strong> {{ $data['name'] }}</p>
    <p style="color: #333333;"><strong>Email:</strong> {{ $data['email'] }}</p>
    <p style="color: #333333;"><strong>Message:</strong> {{ $data['message'] }}</p>
    <p style="color: #333333;">Thank you</p>
  </div>
</body>
</html>
