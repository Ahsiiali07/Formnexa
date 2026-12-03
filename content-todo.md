# Formnexa Content Verification Backlog (`content-todo.md`)

> Internal verification checklist created during Batch 1 content cleanup. This file lives outside `public/`, is not routed on the site, and is excluded from `public/sitemap.xml`.
>
> Only restore or cite removed items below once you have verified the exact rule, figure, credential title, or authoritative source.

---

## 1. Competitor Pricing & Feature Claims Removed

1. **`database/seeders/BlogPostSeeder.php` (ATS Keywords Guide)**
   - **Removed text:** `"You don't need to pay $80/quarter for services like Jobscan."`
   - **What to confirm:** Current official Jobscan pricing (billing interval and USD price) if you decide to cite a dated price comparison later.

2. **`database/seeders/BlogPostSeeder.php` (Canva CV vs ATS-Friendly CV)**
   - **Removed text:** `"Some templates require Canva Pro or paid elements"`
   - **What to confirm:** Whether you want to state Canva's current plan/pricing tier explicitly or keep neutral general wording.

---

## 2. Tax, Legal, Customs & Statutory Claims Removed

3. **`database/seeders/BlogPostSeeder.php` (UK & Germany VAT Invoice Guide)**
   - **Removed text:** Citations of `Section 14 of the German VAT Act (§14 UStG)`, `§14 Abs. 4 Nr. 6 UStG`, `"standard rate is 20%"` for UK VAT, `"DE123456789"` / `GB` prefix requirements, and `"you must include this exact clause"` quoting `Article 196 of EU VAT Directive 2006/112/EC` and `Section 8 of the UK Value Added Tax Act 1994`.
   - **What to confirm:** Exact statutory invoice clauses, VAT standard rate wording, and supply-date citations reviewed for Germany (`UStG`) and post-Brexit UK (`HMRC`) before re-introducing specific legal text.

4. **`database/seeders/BlogPostSeeder.php` (USD Invoice Format for US Clients)**
   - **Removed text:** `"Without this proof, US tax law requires companies to withhold 30% of your earnings as foreign withholding tax!"` and `"Result: The US client does zero withholding tax (0%) and pays your full 100% invoice balance."`
   - **What to confirm:** Exact IRS Form W-8BEN withholding conditions, FDAP vs. non-US-source service rules, and tax-treaty wording with a qualified CPA or IRS source.

5. **`database/seeders/BlogPostSeeder.php` (How to Make a Paystub Online)**
   - **Removed text:** `"verify that your gross income is at least 3x the monthly rent"`, `"Employers are required in most jurisdictions..."`, `"at 1.5x the base rate (under FLSA guidelines)"`, `"Social Security (FICA): 6.2% of gross earnings up to the annual statutory wage cap"`, and `"Medicare: 1.45% of all gross earnings"`.
   - **What to confirm:** Current US federal FICA / Medicare statutory percentages, wage caps, FLSA overtime triggers, and rental screening norms before stating specific figures.

6. **`app/Support/ToolSeoCatalog.php` (`receipt-generator` FAQ)**
   - **Removed text:** `"Yes. Itemized receipts detailing the merchant name, date, payment amount, and service description fulfill standard IRS, HMRC, and global tax deduction documentation criteria."`
   - **What to confirm:** Official IRS / HMRC record-keeping thresholds (e.g., whether receipts suffice alone vs. invoices/VAT receipts for expenses over threshold).

7. **`app/Support/ToolSeoCatalog.php` (`proforma-invoice-generator` Overview & FAQ)**
   - **Removed text:** `"technically a binding good-faith commitment"`, `"Importers require a proforma invoice to secure foreign exchange allocations from central banks, obtain import permits from customs authorities..."`, and `"Customs authorities frequently accept a proforma invoice for preliminary import declaration..."`.
   - **What to confirm:** Exact trade/customs terminology distinguishing proforma estimates from customs commercial invoices in your target markets.

---

## 3. Regional Payroll, Statutory Programs & Labor Laws (`TODO: verify` Backlog)

8. **`database/seeders/data/paystub_posts.php` (Paystub & Salary Slip Guides)**
   - **Removed / neutralized items:**
     - US HSA vs. 401(k) FICA exemption differences and state-by-state paystub disclosure mandates.
     - Overtime threshold rules and annual tax reconciliation specifics.
     - Electronic vs. written paystub delivery consent requirements by state/country.
     - Worker classification (employee vs. contractor) tax penalty claims.
     - Pakistan (`FBR` income tax slabs, `EOBI` caps, `Provident Fund`), India (`TDS`, `EPF` statutory wage limits, state `Professional Tax`), and UAE/KSA (`WPS` transfer mandate, `GOSI` applicability for eligible nationals).
   - **What to confirm:** Official government tax slabs, contribution caps, wage protection (`WPS`) mandates, and statutory allowance exemptions in each target country if you want country-specific rule tables.

---

## 4. Professional Licensing & Resume Example Exceptions

9. **`database/seeders/data/ats_examples_posts.php` (Fresher in Pakistan & Accountant Guides)**
   - **Removed text:**
     - `TODO: verify` exact Pakistan Engineering Council (`PEC`) registration wording before listing PEC registration status.
     - `TODO: verify` local public-sector / government application exceptions where legacy bio-data / CNIC fields are still required separately.
     - `TODO: verify` exact statutory credential naming rules (`CPA`, `ACCA`, `CA` / `ICAP`) and how part-qualified / candidate status must be phrased under each licensing body's rules.
   - **What to confirm:** Exact permitted candidate/member wording from PEC, ICAP, ACCA, AICPA/state accountancy boards, and any public-sector CV requirements in Pakistan.

---

## 5. Employer-Side ATS Screening Behavior (`TODO: source` Backlog)

10. **`database/seeders/data/ats_posts.php` (`ats-resume-score-explained`)**
    - **Removed sentence:** `"Most real-world employer systems do not block candidates using a single automated pass/fail percentage score (TODO: source for employer-side ATS screening behavior)."`
    - **What to confirm:** Primary documentation or vendor research from enterprise ATS vendors (e.g., Greenhouse, Lever, Workday) before stating how employer systems rank or filter applicants.

---

## 6. Unfinished Draft Page Remaining `noindex` (Tracked Here for Visibility)

11. **`resources/views/pages/about.blade.php` (`/about`)**
    - Currently kept intentionally `noindex` and excluded from `public/sitemap.xml` with `TODO:` placeholders for legal operator name, editorial/engineering contact, official support email, and location/jurisdiction.
