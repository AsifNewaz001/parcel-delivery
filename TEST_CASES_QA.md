# Parcel Delivery System - Test Cases & QA Checklist
## Browser-Based User Journey Testing

### Overview
This document provides comprehensive test cases for the parcel delivery POC from a user browser perspective, covering the complete happy path from OTP verification to order confirmation and history tracking.

## User Journey Flow
1. **Authentication (OTP)** → 2. **Order Creation** → 3. **Order Success** → 4. **Ongoing Orders** → 5. **Order History**

---

## 🔐 AUTHENTICATION FLOW TEST CASES

### TC-AUTH-01: Phone Number & Name Entry
**Objective**: Verify user can enter valid details to receive OTP
- **Pre-condition**: User navigates to `/auth`
- **Steps**:
  1. Enter valid name (e.g., "John Doe")
  2. Enter valid phone number (e.g., "+8801712345678" or "01712345678")
  3. Click "Send OTP"
- **Expected Result**: 
  - User advances to OTP entry screen
  - Phone number is displayed as masked/formatted
  - OTP is generated and cached (check logs)
- **Test Data**: 
  - Valid: `+8801712345678`, `01712345678`
  - Invalid: `12345`, `+1234567890`, `021234567890`

### TC-AUTH-02: OTP Verification Success
**Objective**: Verify successful OTP verification leads to order creation page
- **Pre-condition**: OTP sent to user's phone
- **Steps**:
  1. Enter valid 6-digit OTP in input field
  2. Click "Verify"
- **Expected Result**:
  - User is redirected to `/order/create?token=XXX`
  - JWT token is stored in session and localStorage
  - User object is created/updated in database
- **Test Data**: Use actual OTP from cache/logs

### TC-AUTH-03: Invalid OTP Handling
**Objective**: Verify system handles invalid OTP gracefully
- **Steps**:
  1. Enter invalid OTP (e.g., "123456" when actual is different)
  2. Click "Verify"
- **Expected Result**:
  - Error message "Invalid OTP code" displayed
  - User remains on OTP screen
  - Can retry with correct OTP

### TC-AUTH-04: OTP Resend Functionality
**Objective**: Verify user can request new OTP
- **Steps**:
  1. On OTP screen, click "Resend OTP"
- **Expected Result**:
  - New OTP generated and cached
  - Previous OTP is invalidated
  - User can verify with new OTP

---

## 📦 ORDER CREATION TEST CASES

### TC-ORDER-01: Complete Order Form Validation
**Objective**: Verify all form fields accept valid data and enforce validation
- **Pre-condition**: User authenticated and on `/order/create`
- **Form Sections to Test**:

#### Parcel Details:
- **Parcel Type**: Radio buttons (Document/Parcel) - both should be selectable
- **Weight**: Numeric input 0.1-5kg (test: 0.5, 2.0, 5.0)
- **Description**: Text area max 500 chars (test with sample descriptions)

#### Receiver Details:
- **Name**: Text input max 100 chars (test: "Jane Smith")
- **Phone**: Valid BD phone format (test: "+8801812345678")
- **Delivery Address**: Textarea with full address including house, road, area

#### Pickup Details:
- **Pickup Address**: Sender's address with house number, road, area details

#### Payment:
- **Who Pays**: Dropdown (Sender/Receiver)
- **Payment Method**: Radio buttons (Cash/Digital)
- **Amount**: Fixed ৳11 display

### TC-ORDER-02: Form Validation Errors
**Objective**: Verify proper validation error messages
- **Test Cases**:
  - Submit empty form → All required field errors shown
  - Weight < 0.1 or > 5 → Weight validation error
  - Invalid phone format → Phone validation error
  - Description > 500 chars → Description length error

### TC-ORDER-03: Successful Order Submission
**Objective**: Verify order is created successfully with correct data
- **Steps**:
  1. Fill all required fields with valid data:
     - Parcel Type: "Parcel"
     - Weight: "1.5"
     - Description: "Electronics - mobile phone"
     - Receiver Name: "Alice Johnson"
     - Receiver Phone: "+8801987654321"
     - Delivery Address: "House 25, Road 7, Dhanmondi, Dhaka-1205"
     - Pickup Address: "House 10, Road 3, Gulshan, Dhaka-1212"
     - Who Pays: "Sender"
     - Payment Method: "Cash"
  2. Click "Place Order"
- **Expected Result**:
  - Success message "Order placed successfully!" appears
  - User redirected to `/orders?token=XXX`
  - Order stored in database with status "pending"
  - Sender info populated from authenticated user

---

## ✅ ORDER SUCCESS & CONFIRMATION

### TC-SUCCESS-01: Order Confirmation Display
**Objective**: Verify order success feedback and navigation
- **Pre-condition**: Order just submitted successfully
- **Expected Result**:
  - Flash message displayed
  - Automatic redirect to orders list
  - New order appears in "Ongoing Parcels" tab

---

## 📋 ONGOING ORDERS TEST CASES

### TC-ONGOING-01: Ongoing Orders Display
**Objective**: Verify ongoing orders are displayed correctly
- **Pre-condition**: User has created at least one order
- **Steps**:
  1. Navigate to `/orders`
  2. Ensure "Ongoing Parcels" tab is active by default
- **Expected Result**:
  - Orders with status "pending" or "in_transit" displayed
  - Each order shows:
    - Order ID (e.g., "Order #123")
    - Receiver name and phone
    - Truncated delivery address (50 chars max)
    - Parcel type and weight
    - Truncated description (30 chars max)
    - Status badge (yellow for pending)
    - "Est. Pickup: Within 48h" text

### TC-ONGOING-02: Empty Ongoing Orders
**Objective**: Verify display when no ongoing orders exist
- **Pre-condition**: User has no pending/in-transit orders
- **Expected Result**: "No ongoing parcels." message displayed

### TC-ONGOING-03: New Order Button
**Objective**: Verify user can create new order from orders page
- **Steps**:
  1. Click "New Order" button in header
- **Expected Result**: User redirected to `/order/create`

---

## 📚 ORDER HISTORY TEST CASES

### TC-HISTORY-01: Parcel History Tab Navigation
**Objective**: Verify user can switch to history tab
- **Steps**:
  1. On orders page, click "Parcel History" tab
- **Expected Result**:
  - Tab becomes active
  - History section displayed
  - Shows orders with "delivered" or "cancelled" status

### TC-HISTORY-02: History Orders Display
**Objective**: Verify historical orders display correctly
- **Pre-condition**: User has completed/cancelled orders
- **Expected Result**:
  - Shows last 5 historical orders
  - Each order displays:
    - Order ID
    - Receiver name and phone
    - Delivery address (truncated)
    - Parcel type and weight
    - Description (truncated)
    - Creation timestamp
    - Status badge (green for delivered, red for cancelled)

### TC-HISTORY-03: Empty History
**Objective**: Verify display when no historical orders exist
- **Expected Result**: "No parcel history." message displayed

---

## 🔧 CROSS-FUNCTIONAL TEST CASES

### TC-CROSS-01: JWT Token Persistence
**Objective**: Verify JWT token works across page navigation
- **Steps**:
  1. Complete authentication
  2. Navigate between `/order/create` and `/orders`
  3. Refresh pages
- **Expected Result**:
  - User remains authenticated
  - Token persists in session and localStorage
  - No re-authentication required

### TC-CROSS-02: Session Timeout Handling
**Objective**: Verify behavior when session expires
- **Steps**:
  1. Wait for session/token expiration OR manually clear token
  2. Try to access protected pages
- **Expected Result**:
  - User redirected to `/auth`
  - Must re-authenticate to continue

### TC-CROSS-03: Mobile Responsiveness
**Objective**: Verify system works on mobile browsers
- **Test on**: iPhone Safari, Android Chrome
- **Expected Result**:
  - All forms are mobile-friendly
  - Touch interactions work properly
  - Text is readable without zooming

---

## 🎯 PRODUCT MANAGER QA CHECKLIST

### Pre-Demo Verification (Stakeholder POC)

#### ✅ Essential Happy Path
- [ ] **Auth Flow**: Phone + OTP → Order Create (seamless 30-second flow)
- [ ] **Order Form**: All fields work, validation is clear
- [ ] **Sender Details**: Auto-populated from auth (name + phone)
- [ ] **Receiver Details**: Complete address capture (house, road, area)
- [ ] **Payment Options**: Both Cash/Digital selectable
- [ ] **Order Success**: Clear confirmation + redirect to orders

#### ✅ UI/UX Polish
- [ ] **Pathao Branding**: Logo displays correctly
- [ ] **Visual Hierarchy**: Clear section separation in order form
- [ ] **Loading States**: "Sending..." during OTP, form submission feedback  
- [ ] **Error Messages**: User-friendly validation messages
- [ ] **Mobile View**: Responsive on phone screens

#### ✅ Data Integrity
- [ ] **Order Storage**: All form data saves correctly to database
- [ ] **Phone Validation**: BD phone format enforced (+8801XXXXXXXXX)
- [ ] **Weight Limits**: 0.1kg - 5kg enforced
- [ ] **Status Tracking**: Orders appear in correct tab (ongoing/history)

#### ✅ Business Logic
- [ ] **Amount**: Fixed ৳11 collection fee displayed
- [ ] **Order ID**: Sequential numbering works
- [ ] **Timestamps**: Creation time recorded
- [ ] **User Context**: Orders filtered by sender phone

### Demo Script (5-minute walkthrough)
1. **"Let me show you our parcel booking flow"** → `/auth`
2. **"User enters their details"** → Name + Phone + Send OTP
3. **"They verify with the code"** → Enter OTP + Verify → Order form
4. **"Complete parcel details"** → Fill sender/receiver addresses, parcel info
5. **"Select payment method"** → Cash/Digital options + ৳11 fee
6. **"Order confirmed!"** → Success message + ongoing orders view
7. **"Track ongoing deliveries"** → Show pending orders
8. **"View delivery history"** → Switch to history tab

### Risk Mitigation
- **Demo Environment**: Use test phone numbers that don't send real SMS
- **Sample Data**: Pre-populate some historical orders for better demo
- **Fallback Plan**: Have screenshots ready if live demo fails
- **Stakeholder Focus**: Emphasize UI completeness and business flow, not technical architecture
