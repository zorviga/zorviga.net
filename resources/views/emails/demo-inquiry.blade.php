<div style="font-family: Arial, sans-serif; color: #212b36; line-height: 1.6;">
    <h2 style="color: #063d2f;">New Zorviga Platform Demo Request</h2>
    <p><strong>Name:</strong> {{ $inquiry->name }}</p>
    <p><strong>Email:</strong> {{ $inquiry->email }}</p>
    <p><strong>Company:</strong> {{ $inquiry->company ?: 'N/A' }}</p>
    <p><strong>Production Facilities:</strong> {{ $inquiry->facility_count ?: 'N/A' }}</p>
    <hr style="border: none; border-top: 1px solid #dfe3e8; margin: 16px 0;">
    <p><strong>Message:</strong></p>
    <p>{{ $inquiry->message }}</p>
</div>
