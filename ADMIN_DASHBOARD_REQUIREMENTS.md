# Admin Dashboard Requirements

Please create a complete Admin Dashboard for the Beach Resort Booking System.

The admin should have a secure login and access to a professional dashboard where they can manage all users, bookings, schedules, analytics, and reports.

## Admin Dashboard Features

### 1. Dashboard Overview
Display summary cards showing:

- Total Registered Users
- Total Bookings
- Pending Bookings
- Approved Bookings
- Declined Bookings
- Available Rooms
- Monthly Booking Statistics

### 2. User Management
The admin should be able to:

- View all registered users
- Search and filter users
- View user details
- Edit user information
- Deactivate or delete user accounts if necessary

### 3. Booking Management
Display all bookings in a responsive table showing:

- Booking ID
- Customer Name
- Email
- Phone Number
- Selected Room
- Number of Guests
- Check-in Date
- Check-out Date
- Booking Date
- Booking Status

The admin should be able to:

- View booking details
- Approve a booking
- Decline a booking
- Add an optional reason when declining a booking
- Update booking status

When the admin approves or declines a booking:

- The booking status should immediately update on the user's **My Bookings** page.
- The user should automatically receive an email notification informing them whether their booking was approved or declined.

### 4. Booking Calendar
Create a calendar view where the admin can:

- View all booked dates
- See available and unavailable dates
- Prevent double bookings
- Click a booking to view customer details
- Approve or decline bookings directly from the calendar or booking details page

### 5. Analytics Dashboard
Display charts and statistics for:

- Monthly bookings
- Daily bookings
- Booking status distribution (Pending, Approved, Declined)
- Most popular room types
- Number of registered users
- Occupancy trends

### 6. Reports
Allow the admin to generate reports, including:

- Booking Report
- User Report
- Revenue Report (if payments are added later)
- Monthly and yearly booking reports
- Export reports to PDF and Excel

### 7. Notifications
The admin should receive notifications for:

- New booking requests
- New user registrations
- Booking cancellations

### 8. Schedule Management
The admin should have full control over the booking schedule by:

- Viewing all reserved dates
- Approving or declining booking requests based on room availability
- Blocking unavailable dates (e.g., maintenance or private events)
- Preventing multiple bookings for the same room on overlapping dates

## Design Requirements

- Modern Bootstrap 5 admin dashboard
- Sidebar navigation
- Responsive layout
- Dashboard cards with icons
- Data tables with search, filter, sorting, and pagination
- Calendar view for bookings
- Charts for analytics
- Color-coded booking status badges:
  - 🟡 Pending
  - 🟢 Approved
  - 🔴 Declined
- Clean, professional, and easy-to-use interface matching the Beach Resort theme.

The entire admin panel should allow administrators to efficiently manage users, monitor registrations, review booking requests, approve or decline reservations, view booking schedules, and access analytics and reports from one centralized dashboard.
