# HS-HM-ERP — Client Brief and Requirements Questionnaire

**Prepared by:** [Your name]  
**Purpose:** Initial project assessment and discovery discussion  
**Status:** Based on the current repository; client workflows still need confirmation.

## One-minute project summary

HS-HM-ERP is an existing Laravel hospital-management application, not a blank build. It already covers core patient registration, appointments, doctors and staff, admissions and beds, prescriptions, laboratory work, pharmacy dispensing, patient invoicing, payments, accounting, role permissions, and several operational reports. It also has database migrations, demo data, and automated tests for important workflows.

The application is a useful starting point for the client's requirements, but it is not ready to promise as a finished production system. In particular, pharmacy stock is not tracked by purchase batch or supplier, discharge does not check whether billing is settled, and the client needs to confirm exactly what they expect from expense reporting. These should be agreed, implemented, tested with hospital staff, and accepted before production use.

### Suggested introduction to the client

> I reviewed the current application against the workflows you described. It already provides a working foundation for patient care, appointments, admissions, pharmacy sales, billing, and accounting, so we can build on it rather than start from zero. Before I confirm the delivery plan, I would like to agree the pharmacy traceability, discharge-clearance, and expense-report requirements, then prioritize those workflows for a staged demonstration and user acceptance test.

## What is already in the application

- Patient records, medical history, appointments, doctors, staff, beds, wards, and admissions.
- Prescriptions with medicine line items, laboratory requests and results, and radiology/consultation workflows.
- Pharmacy catalogue and dispensing. Sales have line items, decrement stock in the sale transaction, and reject sales that would take stock below zero.
- Patient invoices and partial payments, plus cash closing, day-book, doctor-share, and debtor/occupancy/lab/drug-usage reporting.
- Accounting income and expense entries, monthly lists, and date-range accounting print/summary reports.
- Role-based access for hospital roles, with an administrator permission catalogue.
- Database migrations, an opt-in demonstration data seeder, and automated feature tests covering major workflows.

## Main fit gaps to confirm

### 1. Pharmacy purchasing and batch traceability

The current medicine catalogue stores a medicine, its aggregate quantity, prices, company text, and one expiry date. A sale records which catalogue medicine and quantity were dispensed. It does **not** maintain stock batches/lots, supplier records, purchase receipts, or batch-specific expiry and cost. The existing company field should not be treated as a supplier and purchasing ledger.

**Recommended addition:** supplier records, purchase orders or goods-received entries, batch/lot number, quantity received and remaining, purchase cost, expiry date, and an auditable stock-movement history. Agree whether dispensing should use FEFO (first-expiring, first-out), and how returns, damaged stock, and expired stock are handled.

### 2. Discharge and financial clearance

The current discharge action validates the discharge time, marks the admission discharged, and frees the bed. It does **not** check outstanding invoices, pharmacy charges, or other balances before discharge.

**Recommended addition:** calculate the patient's outstanding balance at discharge and block final clearance until it is settled, with a clearly authorized and audited override if the client permits exceptions. Confirm whether discharge also requires clinical sign-off, return of hospital property, or completion of discharge documents.

### 3. Expense reporting

Expense entry and accounting reports already exist, including date-range print/summary views. The client should clarify whether these meet the request or whether they need a more detailed report—for example, category and supplier filters, receipt attachments, approval status, export to Excel/PDF, or a separate pharmacy-expense view. The report's expected totals and treatment of pharmacy purchases must be agreed before implementation.

## Suggested delivery approach

1. **Confirm scope:** answer the questionnaire below and agree the first-release acceptance criteria.
2. **Implement priority workflows:** add pharmacy purchasing/batches, discharge financial clearance, and the agreed expense report.
3. **Test and demonstrate:** verify permissions, stock calculations, bill balances, report totals, audit history, and exception cases with representative users.
4. **Pilot and prepare for launch:** migrate/verify required data, train users, confirm backups and recovery, and complete client acceptance before enabling production use.

An exact timeline should be estimated after confirming existing-data migration, integrations, user count, and the agreed acceptance criteria. A quick demonstration with synthetic data is not the same as a production go-live.

## Client discovery questionnaire

The answers below are **recommended starting positions**, not decisions made on the client's behalf. Confirm or change each one with the client.

1. **When do you need the first usable release, and what must be included on day one?**  
   **Suggested answer:** Agree a staged pilot date after the scope is fixed. Prioritize patient registration, appointments, billing, safe pharmacy stock control, and discharge clearance; schedule lower-priority enhancements after pilot feedback.

2. **Which care settings and locations are in scope initially?**  
   **Suggested answer:** Start with the named hospital/clinic and its OPD and inpatient workflows. Confirm whether branches, emergency care, theatres, or additional facilities are required for the first release.

3. **What information must be recorded for each medicine stock batch?**  
   **Suggested answer:** At minimum: medicine, batch/lot number, supplier, received date, expiry date, quantity received/remaining, purchase cost, and selling price. Keep batch details on every stock receipt and dispense transaction.

4. **How should suppliers and medicine purchasing work?**  
   **Suggested answer:** Maintain supplier contact and invoice details; record each purchase/receipt against a supplier and batch. Confirm whether purchase orders, partial deliveries, credit terms, and supplier returns are required now or later.

5. **How should the system choose stock and handle expiry?**  
   **Suggested answer:** Recommend FEFO dispensing, warnings before expiry, and blocking expired stock by default. Allow audited adjustments for damaged, returned, or expired stock; confirm who can approve them.

6. **What should prevent a patient from being discharged?**  
   **Suggested answer:** Recommend blocking final discharge while any patient balance remains, including inpatient services and applicable pharmacy charges. Confirm whether estimates, disputed charges, or insurer/panel billing count as settled.

7. **Should an authorized user be able to override a discharge billing block?**  
   **Suggested answer:** If needed, restrict overrides to named senior roles, require a reason, record the user/time, and include overrides in an audit report. Otherwise, make full settlement mandatory.

8. **What must appear on the expense report?**  
   **Suggested answer:** Start with date range, expense category, supplier/payee, reference or receipt, amount, payment method, entered/approved by, and totals by category. Confirm whether the report should be printable, Excel-exportable, PDF-exportable, or all three.

9. **How should expense approvals and supporting documents work?**  
   **Suggested answer:** Agree a minimum approval threshold and who may create, approve, edit, or void an expense. Attach invoices/receipts where required and preserve an audit trail for changes.

10. **Which user roles need access, and what should each role be allowed to do?**  
    **Suggested answer:** Map the client's staff to administrator, reception, doctor, nurse, accountant, pharmacist, and laboratory roles. Review permissions with one representative from each department before launch.

11. **Is existing data being migrated into the application?**  
    **Suggested answer:** Identify the current system and data format, then sample and map patients, medicines, suppliers, batches, balances, and open admissions. Reconcile record counts and financial totals in a staging environment before cutover.

12. **Which integrations are required for the first release?**  
    **Suggested answer:** List SMS/notifications, insurance or panel billing, payment services, laboratory equipment, accounting software, and any national health systems. Prioritize only integrations essential to day-one operations.

13. **What privacy, audit, and retention requirements apply to patient records?**  
    **Suggested answer:** Confirm local legal obligations, authorized access, audit-log retention, attachment storage, backup encryption, and the process for correcting or exporting records. Do not use demo data for actual patient care.

14. **What will count as client acceptance and a successful launch?**  
    **Suggested answer:** Agree role-based test scenarios for registration, appointment, prescription, stock receipt/dispense, invoice/payment, discharge, and expense reporting. Require named-user sign-off, training, a verified backup, and a rollback/support plan before production cutover.

## Readiness note

The current codebase and its tests provide a substantial foundation, but automated tests do not replace workflow approval, security review, data reconciliation, backup/recovery testing, or clinical user acceptance. The client should be told which items are already available, which are proposed changes, and which depend on decisions from this questionnaire.
