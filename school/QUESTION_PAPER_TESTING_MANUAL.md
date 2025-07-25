# Question Paper System - Complete Testing Manual

## Overview
This manual provides step-by-step instructions to test the complete question paper creation and approval workflow in the School Question Bank SaaS system.

## System Components Tested
1. **Staff Dashboard** - Question paper creation (manual and automatic)
2. **Question Selection** - Template-based question selection with proper validation
3. **Paper Submission** - Save draft and submit for review functionality
4. **SchoolAdmin Dashboard** - Question paper approval/rejection interface
5. **Complete Workflow** - End-to-end testing from creation to approval

## Prerequisites
- Server running on `http://localhost:8080`
- Database with sample questions in different subjects and standards
- Test users: Staff and SchoolAdmin accounts

## Test Scenarios

### 1. Manual Question Paper Creation Test

#### Step 1: Login as Staff
1. Navigate to `http://localhost:8080`
2. Click "Login" → "Staff Login"
3. Use credentials: `staff@school.com` / `password123`
4. Verify redirect to staff dashboard

#### Step 2: Create Manual Question Paper
1. Click "Create Question Paper" button
2. Fill in paper details:
   - Title: "Test Manual Paper - Mathematics"
   - Subject: "Mathematics"
   - Standard: "10"
   - Duration: "3.0"
   - Total Marks: "100"
   - Exam Date: Select future date
   - Instructions: "Answer all questions"
3. Select Template: "HSC 1" (should show 100 marks total)
4. Verify template structure:
   - Section 1 (Multiple Choice): 15 marks
   - Section 2 (Short Answer): 20 marks
   - Section 3 (Long Answer): 40 marks
   - Section 4 (Additional Questions): 25 marks

#### Step 3: Test Question Selection Buttons
1. For each section, test:
   - **Select All Button**: Should select all available questions
   - **Select Required Button**: Should select exact number needed (e.g., 15 for Section 1)
   - **Clear All Button**: Should deselect all questions
2. Verify question counts update correctly
3. Verify "Select Required (X)" shows correct number, not 0

#### Step 4: Complete Paper and Submit
1. Select required questions for all sections
2. Test "Preview" button - should show paper preview
3. Test "Save Draft" - should save with status 'draft'
4. Test "Submit for Review" - should change status to 'pending_review'
5. Verify success message and modal closure

### 2. Automatic Question Paper Creation Test

#### Step 1: Create Automatic Paper
1. Click "Create Question Paper" again
2. Fill in different details:
   - Title: "Test Auto Paper - Science"
   - Subject: "Science"
   - Standard: "10"
   - Template: "HSC 2"
3. Click "Auto Generate" button
4. Verify questions are automatically selected
5. Submit for review

### 3. SchoolAdmin Approval Test

#### Step 1: Login as SchoolAdmin
1. Logout from staff account
2. Login as SchoolAdmin: `admin@school.com` / `password123`
3. Navigate to SchoolAdmin dashboard

#### Step 2: Review Question Papers
1. Locate "Question Papers for Review" section
2. Verify both test papers appear with status "Pending Review"
3. Test status filter dropdown (All, Pending Review, Approved, Rejected)
4. Test pagination if multiple papers exist

#### Step 3: Approve/Reject Papers
1. **Approve First Paper**:
   - Click "Approve" button
   - Add feedback: "Well structured paper"
   - Confirm approval
   - Verify status changes to "Approved"

2. **Reject Second Paper**:
   - Click "Reject" button
   - Add feedback: "Needs more variety in question types"
   - Confirm rejection
   - Verify status changes to "Rejected"

### 4. Complete Workflow Verification

#### Step 1: Database Verification
Check question_papers table for:
- Correct status updates
- admin_feedback populated
- reviewed_by and reviewed_at timestamps
- All paper details saved correctly

#### Step 2: Staff Dashboard Update
1. Login back as staff
2. Verify approved papers show in "My Question Papers"
3. Verify rejected papers show with admin feedback
4. Test that rejected papers can be edited and resubmitted

## Expected Results

### Question Selection Buttons
- ✅ "Select Required (X)" shows correct count, not 0
- ✅ Select All button works for all sections
- ✅ Clear All button works for all sections
- ✅ Question counts update dynamically

### Template Structure (HSC 1 & HSC 2)
- ✅ Section 1: 15 marks (Multiple Choice)
- ✅ Section 2: 20 marks (Short Answer)
- ✅ Section 3: 40 marks (Long Answer)
- ✅ Section 4: 25 marks (Additional Questions)
- ✅ Total: 100 marks

### Paper Submission
- ✅ Save Draft creates paper with status 'draft'
- ✅ Submit for Review creates paper with status 'pending_review'
- ✅ Success notifications appear
- ✅ Modal closes after submission

### SchoolAdmin Approval
- ✅ Papers appear in review interface
- ✅ Filtering works correctly
- ✅ Approval updates status to 'approved'
- ✅ Rejection requires feedback and updates status
- ✅ Timestamps and reviewer info saved

### Database Integrity
- ✅ All paper data saved correctly
- ✅ Question associations maintained
- ✅ Status workflow enforced
- ✅ Audit trail complete

## Troubleshooting

### Common Issues
1. **"Select Required (0)" showing**: Check template property access in JavaScript
2. **Questions not loading**: Verify database has questions for selected subject/standard
3. **Submission failing**: Check CSRF tokens and API endpoints
4. **Approval not working**: Verify SchoolAdmin controller methods

### Debug Steps
1. Check browser console for JavaScript errors
2. Check server logs for PHP errors
3. Verify database connections
4. Test API endpoints individually

## Success Criteria
All test scenarios should pass without errors, demonstrating:
- Complete question paper creation workflow
- Proper template functionality with correct mark distribution
- Working selection buttons with accurate counts
- Successful submission and approval process
- Database integrity throughout the workflow
