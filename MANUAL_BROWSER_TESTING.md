# Manual Browser Testing Guide
## Parcel Delivery POC - Complete User Journey

**🚀 Quick Start**: Server is running at `http://127.0.0.1:8001`

---

## 📋 PRE-TESTING CHECKLIST

### ✅ Environment Setup
- [ ] Laravel server running (`php artisan serve --port=8001`)
- [ ] Database migrated (`php artisan migrate`)
- [ ] Browser dev tools open (F12)
- [ ] Network tab monitoring requests
- [ ] Console tab monitoring JavaScript

### ✅ Test Data Ready
```
Test Phone Numbers: +8801712345678, +8801987654321
Test Names: John Doe, Alice Johnson
Test OTP: Check Laravel logs for generated OTP codes
```

---

## 🔐 AUTHENTICATION FLOW TESTING

### Step 1: Homepage Redirect Test
**URL**: `http://127.0.0.1:8001/`
**Expected**: Auto-redirect to `/auth`

### Step 2: Authentication Page Load (TC-AUTH-01)
**URL**: `http://127.0.0.1:8001/auth`

**✅ Visual Verification**:
- [ ] Pathao logo visible
- [ ] "Person Details" heading
- [ ] "Enter your details to get started" subtitle
- [ ] Name input field
- [ ] Phone input field with placeholder "+8801XXXXXXXXX"
- [ ] "Send OTP" button
- [ ] "Download Pathao App" link

**✅ Form Interaction**:
1. **Enter Name**: "John Doe"
2. **Enter Phone**: "+8801712345678"
3. **Click "Send OTP"**

**Expected Result**: 
- Page transitions to OTP entry step
- Phone number displayed as masked
- "Enter OTP" heading appears
- "Enter the code sent to +8801712345678" message

### Step 3: OTP Verification (TC-AUTH-02 & TC-AUTH-03)
**Check Laravel Logs**: `tail -f storage/logs/laravel.log` for OTP code

**✅ Valid OTP Test**:
1. **Enter correct 6-digit OTP**
2. **Click "Verify"**
**Expected**: Redirect to `/order/create?token=XXX`

**✅ Invalid OTP Test**:
1. **Enter wrong OTP** (e.g., "123456")
2. **Click "Verify"**
**Expected**: Error message "Invalid OTP code" appears

**✅ Resend OTP Test**:
1. **Click "Resend OTP"**
2. **Check logs for new OTP**
**Expected**: New OTP generated, can verify with new code

---

## 📦 ORDER CREATION TESTING

### Step 4: Order Form Access (TC-ORDER-01)
**URL**: `http://127.0.0.1:8001/order/create?token=XXX`

**✅ Page Structure**:
- [ ] "Create New Order" heading
- [ ] Sender info display: "Sender: John Doe (+8801712345678)"
- [ ] Four main sections visible:
  - Parcel Details
  - Receiver Details  
  - Pickup Address
  - Payment

**✅ Parcel Details Section**:
- [ ] Radio buttons: Document/Parcel (default: Document)
- [ ] Weight input (0.1-5kg, step 0.1)
- [ ] Description textarea
- [ ] Guidelines box with prohibited items info
- [ ] "View Packaging Guidelines" button

**✅ Receiver Details Section**:
- [ ] Receiver Name input
- [ ] Receiver Phone input (BD format)
- [ ] Delivery Address textarea

**✅ Pickup Address Section**:
- [ ] Pickup Address textarea

**✅ Payment Section**:
- [ ] "Who Pays?" dropdown (Sender/Receiver)
- [ ] Payment Method radio buttons (Cash/Digital)
- [ ] "Amount to collect: ৳11" display

### Step 5: Form Validation Testing (TC-ORDER-02)
**Test Invalid Inputs**:

1. **Submit Empty Form**:
   - Click "Place Order" without filling anything
   - **Expected**: Required field errors appear

2. **Weight Validation**:
   - Enter weight `0.05` (below minimum)
   - **Expected**: Validation error
   - Enter weight `6.0` (above maximum)
   - **Expected**: Validation error

3. **Phone Validation**:
   - Enter invalid phone "12345" in receiver phone
   - **Expected**: Phone format error

4. **Description Length**:
   - Enter 501+ characters in description
   - **Expected**: Length validation error

### Step 6: Successful Order Submission (TC-ORDER-03)
**Fill Complete Valid Form**:
```
Parcel Type: Parcel
Weight: 1.5
Description: Electronics - mobile phone charger
Receiver Name: Alice Johnson
Receiver Phone: +8801987654321
Delivery Address: House 25, Road 7, Dhanmondi, Dhaka-1205, Bangladesh
Pickup Address: House 10, Road 3, Gulshan-1, Dhaka-1212, Bangladesh
Who Pays: Sender
Payment Method: Cash
```

**Click "Place Order"**

**Expected Results**:
- [ ] Success flash message: "Order placed successfully!"
- [ ] Redirect to `/orders?token=XXX`
- [ ] New order appears in ongoing orders

---

## 📋 ORDERS MANAGEMENT TESTING

### Step 7: Ongoing Orders Display (TC-ONGOING-01)
**URL**: `http://127.0.0.1:8001/orders?token=XXX`

**✅ Page Structure**:
- [ ] Pathao logo and navigation
- [ ] "New Order" button
- [ ] Tab navigation: "Ongoing Parcels" | "Parcel History"
- [ ] "Ongoing Parcels" active by default

**✅ Order Card Display**:
- [ ] Order ID (e.g., "Order #1")
- [ ] Receiver info: "Alice Johnson (+8801987654321)"
- [ ] Truncated delivery address (50 chars max)
- [ ] Parcel type and weight: "Parcel • 1.5kg"
- [ ] Truncated description (30 chars max)
- [ ] Status badge: "Pending" (yellow background)
- [ ] "Est. Pickup: Within 48h" text

**✅ Empty State Test**:
- If no orders exist: "No ongoing parcels." message

### Step 8: Order History Testing (TC-HISTORY-01)
**Click "Parcel History" Tab**

**✅ Tab Switching**:
- [ ] History tab becomes active
- [ ] Content switches to history section
- [ ] "Parcel History" heading visible

**✅ Create Test History Order** (via database/admin):
```sql
INSERT INTO orders (sender_name, sender_phone, receiver_name, receiver_phone, delivery_address, pickup_address, parcel_type, weight, description, amount_collect, payment_method, who_pays, status, created_at, updated_at) 
VALUES ('John Doe', '+8801712345678', 'Bob Smith', '+8801123456789', 'Test delivery address', 'Test pickup address', 'Document', 0.5, 'Important documents', 11, 'Digital', 'Receiver', 'delivered', NOW(), NOW());
```

**✅ History Display**:
- [ ] Order appears in history
- [ ] Status badge: "Delivered" (green) or "Cancelled" (red)
- [ ] Creation timestamp visible
- [ ] Order details properly displayed

**✅ Empty History State**:
- If no history exists: "No parcel history." message

---

## 🔧 CROSS-FUNCTIONAL TESTING

### Step 9: JWT Token Persistence (TC-CROSS-01)
**Test Token Workflow**:
1. **Complete authentication** → Note the token in URL
2. **Navigate to** `/order/create` → Should work without re-auth
3. **Navigate to** `/orders` → Should work without re-auth
4. **Refresh any page** → Should maintain authentication
5. **Check localStorage** → JWT token should be stored

**✅ Expected Behavior**:
- [ ] Token persists across navigation
- [ ] No re-authentication required
- [ ] Protected pages accessible with valid token

### Step 10: Session Timeout Testing (TC-CROSS-02)
**Test Session Expiry**:
1. **Clear localStorage** → Remove 'jwt_token'
2. **Try accessing** `/order/create` directly
**Expected**: Redirect to `/auth`

### Step 11: Mobile Responsiveness (TC-CROSS-03)
**Device Testing**:
1. **Open Browser Dev Tools** → Toggle device simulation
2. **Test on iPhone** → All forms should be touch-friendly
3. **Test on Android** → Text readable without zooming
4. **Check form interactions** → Touch targets adequate size

**✅ Mobile Checklist**:
- [ ] Forms are mobile-optimized
- [ ] Text is readable without zoom
- [ ] Touch interactions work smoothly
- [ ] Navigation is thumb-friendly

---

## 🎯 PRODUCT MANAGER QA VERIFICATION

### ✅ Business Flow Validation
- [ ] **30-second auth flow**: Phone → OTP → Order form
- [ ] **Complete address capture**: House numbers, roads, areas
- [ ] **Payment options**: Cash and Digital both selectable
- [ ] **Fixed pricing**: ৳11 collection fee displayed
- [ ] **Order tracking**: Status progression visible

### ✅ UI/UX Polish Verification
- [ ] **Branding**: Pathao logo prominently displayed
- [ ] **Loading states**: "Sending..." during OTP
- [ ] **Error handling**: Clear, user-friendly messages
- [ ] **Visual hierarchy**: Clear section separation
- [ ] **Form guidance**: Helpful placeholders and hints

### ✅ Data Integrity Checks
**Open Browser Dev Tools → Network Tab**:
- [ ] **Form submissions**: All data sent correctly to server
- [ ] **Authentication**: JWT tokens properly generated/validated
- [ ] **Order creation**: Database insertions successful
- [ ] **Order retrieval**: Correct user filtering applied

---

## 🚨 CRITICAL ISSUES TO WATCH FOR

### Authentication Issues
- ❌ OTP not generating (check Laravel logs)
- ❌ Invalid phone format acceptance
- ❌ Token not persisting between pages
- ❌ Redirect loops

### Form Issues  
- ❌ Form submission without validation
- ❌ Weight limits not enforced
- ❌ Phone format validation bypassed
- ❌ Required fields submitting empty

### Display Issues
- ❌ Orders not appearing after creation
- ❌ Wrong user's orders showing
- ❌ Status badges missing or incorrect
- ❌ Mobile layout broken

### Performance Issues
- ❌ Slow page loads (>2 seconds)
- ❌ Form submission delays
- ❌ JavaScript errors in console
- ❌ Network request failures

---

## 📊 TESTING COMPLETION REPORT

### ✅ Test Execution Summary
```
□ TC-AUTH-01: Phone & Name Entry
□ TC-AUTH-02: OTP Verification Success  
□ TC-AUTH-03: Invalid OTP Handling
□ TC-AUTH-04: OTP Resend Functionality
□ TC-ORDER-01: Complete Order Form
□ TC-ORDER-02: Form Validation Errors
□ TC-ORDER-03: Successful Order Submission
□ TC-ONGOING-01: Ongoing Orders Display
□ TC-ONGOING-02: Empty Ongoing Orders
□ TC-ONGOING-03: New Order Button
□ TC-HISTORY-01: Parcel History Tab
□ TC-HISTORY-02: History Orders Display
□ TC-HISTORY-03: Empty History
□ TC-CROSS-01: JWT Token Persistence
□ TC-CROSS-02: Session Timeout
□ TC-CROSS-03: Mobile Responsiveness
```

### 🎯 Stakeholder Demo Readiness
**DEMO SCRIPT** (5-minute walkthrough):
1. **"Authentication Flow"** → Show phone + OTP verification (30 seconds)
2. **"Order Creation"** → Fill complete form with addresses (2 minutes)  
3. **"Payment Selection"** → Show Cash/Digital options + ৳11 fee (30 seconds)
4. **"Order Success"** → Demonstrate confirmation + redirect (30 seconds)
5. **"Order Tracking"** → Show ongoing orders tab (1 minute)
6. **"Order History"** → Switch to history tab (30 seconds)

**Result**: ✅ **POC READY FOR STAKEHOLDER DEMONSTRATION**