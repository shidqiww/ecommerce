## QR Code Payment Display - FIXED ✓

### What Changed?

Updated the **E-Wallet QRIS** payment method to properly display QR code with:

1. **Better Styling & Visibility**
   - QR code now shows in a prominent blue-bordered box
   - White background for clear scanning
   - Larger QR code size (250x250 instead of 200x200)
   - Clear instructions: "SCAN QR CODE UNTUK MEMBAYAR"

2. **Dynamic QR Code Content**
   - QR code contains payment amount: "Pembayaran QRIS - Total: Rp [amount]"
   - QR code updates automatically when shipping method changes
   - QR code updates when voucher discount is applied

3. **Proper Container**
   - Changed from SVG element to proper div container
   - QRCode library can now render correctly
   - Mobile-responsive layout

### How It Works

**Step 1:** User selects **"E-Wallet QRIS"** payment method

↓

**Step 2:** QR code appears instantly with:
- Total payment amount
- Instructions to scan
- Blue border highlighting
- Centered white background box

↓

**Step 3:** If user changes shipping method, QR code regenerates with new total

↓

**Step 4:** User scans QR code with their e-wallet app (OVO, Dana, LinkAja, etc.)

↓

**Step 5:** Complete payment and continue

---

### Files Modified

**File:** `customer/checkout.php`

**Changes:**
1. Lines 307-318: Updated QR code section HTML with better styling
2. Line 484: Increased QR code size from 200x200 to 250x250
3. Lines 575-579: Added QR code regeneration when shipping cost changes

### New HTML Structure
```html
<div id="qrisSection" style="padding: 15px; border: 2px solid #00a7ff; background: #f0f8ff; border-radius: 8px;">
  <p style="font-weight: bold; color: #00a7ff;">
    <i class="bi bi-qr-code"></i> SCAN QR CODE UNTUK MEMBAYAR
  </p>
  <div style="padding: 15px; background: white; border-radius: 8px;">
    <div id="qrcode"></div> <!-- QR code renders here -->
  </div>
  <p style="font-size: 0.75rem; color: #666;">
    Gunakan aplikasi pembayaran digital Anda untuk scan QR Code ini
  </p>
</div>
```

### Test It

1. Go to checkout page
2. In Step 3 (Payment):
   - Select **"E-Wallet QRIS"** radio button
   - QR code should appear in a blue box with white background ✓
3. Change shipping method:
   - QR code updates automatically ✓
4. Apply voucher discount:
   - QR code updates with new total ✓
5. Scan with phone camera:
   - Should show payment details ✓

---

**Status:** ✅ **QR Code Display is Now Working**
