"""
Generate Project Report for The Happy Oven Bakery E-commerce Website
"""
from docx import Document
from docx.shared import Inches, Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_LINE_SPACING
from docx.enum.style import WD_STYLE_TYPE
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml.ns import qn
from docx.oxml import OxmlElement
import os

OUTPUT = r"e:\xampp\htdocs\the-happy-oven\docs\The_Happy_Oven_Project_Report.docx"
os.makedirs(os.path.dirname(OUTPUT), exist_ok=True)

doc = Document()

# --- Page setup ---
for section in doc.sections:
    section.top_margin = Cm(2.5)
    section.bottom_margin = Cm(2.5)
    section.left_margin = Cm(2.5)
    section.right_margin = Cm(2.5)

# --- Styles ---
styles = doc.styles

style_normal = styles['Normal']
style_normal.font.name = 'Times New Roman'
style_normal.font.size = Pt(12)
style_normal.paragraph_format.space_after = Pt(8)
style_normal.paragraph_format.line_spacing = 1.15

for i in range(1, 4):
    s = styles[f'Heading {i}']
    s.font.name = 'Times New Roman'
    s.font.color.rgb = RGBColor(0x3D, 0x26, 0x14)
    s.font.bold = True
    if i == 1:
        s.font.size = Pt(16)
        s.paragraph_format.space_before = Pt(18)
        s.paragraph_format.space_after = Pt(10)
    elif i == 2:
        s.font.size = Pt(14)
        s.paragraph_format.space_before = Pt(14)
        s.paragraph_format.space_after = Pt(8)
    else:
        s.font.size = Pt(12)
        s.paragraph_format.space_before = Pt(10)
        s.paragraph_format.space_after = Pt(6)


def set_run_font(run, size=12, bold=False, italic=False, color=None):
    run.font.name = 'Times New Roman'
    run._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')
    run.font.size = Pt(size)
    run.bold = bold
    run.italic = italic
    if color:
        run.font.color.rgb = color


def add_para(text, align='left', size=12, bold=False, italic=False, space_after=8):
    p = doc.add_paragraph()
    if align == 'center':
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    elif align == 'justify':
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    elif align == 'right':
        p.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    run = p.add_run(text)
    set_run_font(run, size=size, bold=bold, italic=italic)
    p.paragraph_format.space_after = Pt(space_after)
    return p


def add_bullet(text, level=0):
    p = doc.add_paragraph(text, style='List Bullet')
    p.paragraph_format.left_indent = Cm(0.75 + level * 0.5)
    for run in p.runs:
        set_run_font(run, size=12)
    return p


def add_numbered(text):
    p = doc.add_paragraph(text, style='List Number')
    for run in p.runs:
        set_run_font(run, size=12)
    return p


def add_table(headers, rows):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.style = 'Table Grid'
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    hdr = table.rows[0].cells
    for i, h in enumerate(headers):
        hdr[i].text = h
        for p in hdr[i].paragraphs:
            for run in p.runs:
                set_run_font(run, size=11, bold=True)
    for r_idx, row in enumerate(rows):
        cells = table.rows[r_idx + 1].cells
        for c_idx, val in enumerate(row):
            cells[c_idx].text = str(val)
            for p in cells[c_idx].paragraphs:
                for run in p.runs:
                    set_run_font(run, size=10)
    doc.add_paragraph()
    return table


def page_break():
    doc.add_page_break()


# ============================================================
# 1. TITLE PAGE
# ============================================================
for _ in range(2):
    add_para('', space_after=6)

add_para('A PROJECT REPORT', align='center', size=16, bold=True, space_after=6)
add_para('ON', align='center', size=14, space_after=12)
add_para('THE HAPPY OVEN', align='center', size=22, bold=True, space_after=4)
add_para('Bakery E-Commerce Website', align='center', size=16, bold=True, space_after=8)
add_para('Using PHP, MySQL, HTML5, CSS3, Bootstrap 5, JavaScript & jQuery', align='center', size=12, italic=True, space_after=24)

add_para('Submitted in partial fulfillment of the requirements', align='center', size=12, space_after=4)
add_para('for the award of the degree / diploma', align='center', size=12, space_after=18)

add_para('[Your Course / Degree Name]', align='center', size=13, bold=True, space_after=4)
add_para('[Your College / Institute Name]', align='center', size=12, space_after=24)

add_para('Submitted By', align='center', size=12, bold=True, space_after=6)
add_para('[Student Full Name]', align='center', size=12, space_after=2)
add_para('Enrollment / Roll No.: [Your Number]', align='center', size=12, space_after=18)

add_para('Under the Guidance of', align='center', size=12, bold=True, space_after=6)
add_para('[Guide / Faculty Name]', align='center', size=12, space_after=2)
add_para('[Designation]', align='center', size=12, space_after=24)

add_para('Academic Year: 2025 – 2026', align='center', size=12, bold=True, space_after=6)

page_break()

# ============================================================
# 2. CERTIFICATE (College provided)
# ============================================================
doc.add_heading('CERTIFICATE', level=1)
add_para(
    'Note: The official Certificate page is provided by the college / institute. '
    'Please insert the college-issued certificate in this section of the printed report. '
    'A blank space is reserved here for that purpose.',
    align='justify', italic=True
)
add_para('')
add_para('[Insert College Certificate Here]', align='center', size=14, bold=True, space_after=40)
add_para(
    'This is to certify that the project entitled “The Happy Oven – Bakery E-Commerce Website” '
    'has been carried out by [Student Name], Enrollment No. [Number], under the guidance of '
    '[Guide Name], and is submitted in partial fulfillment of the requirements of [Course Name].',
    align='justify'
)
add_para('')
add_para('Date: ____________________', space_after=20)
add_para('Signature of Guide: ____________________', space_after=12)
add_para('Signature of HOD / Principal: ____________________', space_after=12)

page_break()

# ============================================================
# 3. ACKNOWLEDGMENT (College provided)
# ============================================================
doc.add_heading('ACKNOWLEDGMENT', level=1)
add_para(
    'Note: If the college provides a standard Acknowledgment format, please replace this page '
    'with the official version. The text below may be used or adapted as needed.',
    align='justify', italic=True
)
add_para('')
add_para(
    'I would like to express my sincere gratitude to everyone who helped me complete this project successfully. '
    'First and foremost, I thank my project guide, [Guide Name], for continuous support, valuable suggestions, '
    'and encouragement throughout the development of this bakery e-commerce website.',
    align='justify'
)
add_para(
    'I am also thankful to the Head of the Department and the faculty members of [College Name] for providing '
    'the necessary facilities and academic environment that made this work possible.',
    align='justify'
)
add_para(
    'Special thanks to my classmates and friends who shared useful ideas during the design and testing phase. '
    'Finally, I am grateful to my family for their patience and moral support.',
    align='justify'
)
add_para('')
add_para('Student Name: ____________________', space_after=6)
add_para('Date: ____________________', space_after=6)

page_break()

# ============================================================
# 4. TABLE OF CONTENTS
# ============================================================
doc.add_heading('TABLE OF CONTENTS', level=1)

toc_items = [
    ('1.', 'Introduction & Objective', '5'),
    ('1.1', 'Introduction', ''),
    ('1.2', 'Project Objective', ''),
    ('1.3', 'Scope of the Project', ''),
    ('1.4', 'Technology Stack', ''),
    ('2.', 'System Analysis', ''),
    ('2.1', 'Problem Definition', ''),
    ('2.2', 'Existing System', ''),
    ('2.3', 'Proposed System', ''),
    ('2.4', 'Feasibility Study', ''),
    ('2.5', 'Hardware & Software Requirements', ''),
    ('3.', 'System Design', ''),
    ('3.1', 'System Architecture', ''),
    ('3.2', 'Module Description', ''),
    ('3.3', 'Data Flow Diagram (DFD)', ''),
    ('3.4', 'Entity Relationship (ER) Diagram', ''),
    ('3.5', 'Use Case Overview', ''),
    ('3.6', 'Folder Structure', ''),
    ('4.', 'Data Dictionary', ''),
    ('5.', 'Implementation', ''),
    ('5.1', 'Admin Panel Features', ''),
    ('5.2', 'Customer Website Features', ''),
    ('5.3', 'Screenshots', ''),
    ('6.', 'Testing', ''),
    ('6.1', 'Testing Strategy', ''),
    ('6.2', 'Test Cases and Results', ''),
    ('7.', 'Conclusion & Future Scope', ''),
    ('7.1', 'Conclusion', ''),
    ('7.2', 'Future Scope', ''),
    ('', 'References', ''),
]

for num, title, _ in toc_items:
    p = doc.add_paragraph()
    label = f'{num}  {title}'.strip() if num else title
    run = p.add_run(label)
    set_run_font(run, size=12, bold=bool(num and not '.' in num[1:] and num.endswith('.')))
    if num.count('.') == 1 and not num.endswith('.'):
        p.paragraph_format.left_indent = Cm(0.5)
    elif num.count('.') >= 1 and len(num) > 2:
        p.paragraph_format.left_indent = Cm(0.75)

page_break()

# ============================================================
# 5. INTRODUCTION & OBJECTIVE
# ============================================================
doc.add_heading('1. INTRODUCTION & OBJECTIVE', level=1)

doc.add_heading('1.1 Introduction', level=2)
add_para(
    'Online shopping has become a regular part of daily life. People prefer ordering food and bakery items '
    'from home rather than standing in long queues. Many small bakeries still depend only on walk-in customers '
    'and phone orders. This limits their reach and makes order tracking difficult.',
    align='justify'
)
add_para(
    '“The Happy Oven” is a bakery e-commerce website developed to solve this problem. The platform allows '
    'customers to browse cakes, breads, pastries, cookies, cupcakes, and donuts online, add items to the cart, '
    'and place orders for delivery. At the same time, the bakery admin can manage products, categories, stock, '
    'orders, customers, and sales reports from a secure admin panel.',
    align='justify'
)
add_para(
    'The website is built using Core PHP and MySQL on the server side, with HTML5, CSS3, Bootstrap 5, '
    'JavaScript, and jQuery on the client side. The design follows a warm bakery theme using cream, brown, '
    'light orange, and soft yellow colors so that the brand feels welcoming and premium.',
    align='justify'
)

doc.add_heading('1.2 Project Objective', level=2)
add_para('The main objectives of this project are as follows:', align='justify')
add_bullet('To develop a responsive bakery e-commerce website for The Happy Oven.')
add_bullet('To provide an easy shopping experience with product browsing, search, filters, cart, and checkout.')
add_bullet('To create a secure admin panel for managing catalog, orders, customers, and sales.')
add_bullet('To maintain proper relational database design with clear relationships between tables.')
add_bullet('To apply form validation, session-based authentication, password hashing, and CSRF protection.')
add_bullet('To present a clean UI/UX that reflects bakery branding and works well on mobile and desktop.')

doc.add_heading('1.3 Scope of the Project', level=2)
add_para('The project covers two major parts:', align='justify')
add_para('Customer Website', bold=True, space_after=4)
add_bullet('Home, Shop, Product Detail, Cart, Checkout')
add_bullet('Customer Registration, Login, Logout, and My Account')
add_bullet('About Us, Contact Us, FAQ, Privacy Policy, Terms & Conditions, Return & Refund Policy')
add_bullet('Newsletter subscription and contact message form')

add_para('Admin Panel', bold=True, space_after=4)
add_bullet('Admin registration, login, logout, and profile management')
add_bullet('Dashboard with totals and sales statistics')
add_bullet('Category, Product, Order, Customer, Sales, and Contact Message management')

add_para(
    'Payment is currently supported as Cash on Delivery (COD). Online payment gateways can be added later as an extension.',
    align='justify'
)

doc.add_heading('1.4 Technology Stack', level=2)
add_table(
    ['Layer', 'Technology', 'Purpose'],
    [
        ['Backend', 'Core PHP', 'Business logic, authentication, CRUD operations'],
        ['Database', 'MySQL', 'Storing products, orders, users, and messages'],
        ['Frontend Markup', 'HTML5', 'Page structure and semantic content'],
        ['Styling', 'CSS3 + Bootstrap 5', 'Responsive layout and bakery theme'],
        ['Scripting', 'JavaScript + jQuery', 'Cart actions, validation, UI interactions'],
        ['Charts', 'Chart.js', 'Admin sales statistics graph'],
        ['Server', 'XAMPP (Apache + MySQL)', 'Local development and hosting'],
    ]
)

page_break()

# ============================================================
# 6. SYSTEM ANALYSIS
# ============================================================
doc.add_heading('2. SYSTEM ANALYSIS', level=1)

doc.add_heading('2.1 Problem Definition', level=2)
add_para(
    'Traditional bakeries often face these challenges:',
    align='justify'
)
add_bullet('Limited visibility beyond the local shop area')
add_bullet('Manual order booking by phone or paper notes, which can cause mistakes')
add_bullet('No clear stock tracking for popular items')
add_bullet('Difficulty in preparing daily, monthly, or yearly sales reports')
add_bullet('No convenient way for customers to view the full menu with prices and offers')
add_para(
    'Because of these issues, both the bakery owner and the customer experience unnecessary delays and confusion. '
    'An online system can reduce this gap by bringing catalogue, cart, orders, and reports into one place.',
    align='justify'
)

doc.add_heading('2.2 Existing System', level=2)
add_para(
    'In many small bakeries, orders are still taken over the counter or through WhatsApp/phone calls. '
    'Product availability is checked manually. Sales records may be kept in notebooks or simple spreadsheets. '
    'There is usually no customer account history, no online cart, and no structured admin dashboard.',
    align='justify'
)
add_para('Limitations of the existing approach:', bold=True, space_after=4)
add_bullet('High chance of human error in order details and billing')
add_bullet('Poor scalability when order volume increases')
add_bullet('Weak reporting and inventory control')
add_bullet('No self-service browsing experience for customers')

doc.add_heading('2.3 Proposed System', level=2)
add_para(
    'The proposed system is a complete bakery e-commerce platform named The Happy Oven. Customers can register, '
    'browse products by category, apply filters, manage cart quantities, and place orders with shipping details. '
    'Admins can control the full catalogue, update order status, view customer details, reply to contact messages, '
    'and generate sales reports.',
    align='justify'
)
add_para('Key benefits of the proposed system:', bold=True, space_after=4)
add_bullet('24×7 online product listing and ordering')
add_bullet('Centralized management of products, stock, and discounts')
add_bullet('Order tracking with status updates (pending to completed / cancelled)')
add_bullet('Secure login for both admin and customers')
add_bullet('Responsive design suitable for phones, tablets, and desktops')

doc.add_heading('2.4 Feasibility Study', level=2)

doc.add_heading('2.4.1 Technical Feasibility', level=3)
add_para(
    'The selected technologies (PHP, MySQL, Bootstrap, jQuery) are mature, widely supported, and easy to host on '
    'shared servers or XAMPP. No expensive licenses are required. Therefore, the project is technically feasible.',
    align='justify'
)

doc.add_heading('2.4.2 Operational Feasibility', level=3)
add_para(
    'Admin users can manage everyday bakery operations through simple forms and tables. Customers need only basic '
    'internet browsing skills. Training effort is low, so the system is operationally feasible.',
    align='justify'
)

doc.add_heading('2.4.3 Economic Feasibility', level=3)
add_para(
    'Development tools used in this project are free and open source. Hosting cost for a small bakery website is '
    'reasonable. Improved order handling and wider customer reach can give a good return compared to the investment. '
    'Hence, the project is economically feasible.',
    align='justify'
)

doc.add_heading('2.5 Hardware & Software Requirements', level=2)
add_para('Hardware Requirements', bold=True, space_after=4)
add_table(
    ['Component', 'Minimum Requirement'],
    [
        ['Processor', 'Intel Core i3 or equivalent'],
        ['RAM', '4 GB (8 GB recommended)'],
        ['Storage', '20 GB free disk space'],
        ['Display', '1366 × 768 or higher'],
        ['Internet', 'Stable broadband connection'],
    ]
)
add_para('Software Requirements', bold=True, space_after=4)
add_table(
    ['Software', 'Details'],
    [
        ['Operating System', 'Windows 10 / 11'],
        ['Web Server', 'Apache (via XAMPP)'],
        ['PHP Version', 'PHP 8.0 or above'],
        ['Database', 'MySQL 5.7 / MariaDB / MySQL 8'],
        ['Browser', 'Chrome, Edge, Firefox (latest)'],
        ['Editor', 'VS Code / Cursor / any code editor'],
    ]
)

page_break()

# ============================================================
# 7. SYSTEM DESIGN
# ============================================================
doc.add_heading('3. SYSTEM DESIGN', level=1)

doc.add_heading('3.1 System Architecture', level=2)
add_para(
    'The application follows a simple three-tier style architecture:',
    align='justify'
)
add_numbered('Presentation Layer – HTML pages, Bootstrap layout, CSS theme, and jQuery scripts.')
add_numbered('Application Layer – PHP scripts that handle validation, sessions, cart logic, and CRUD.')
add_numbered('Data Layer – MySQL database accessed through PDO prepared statements.')
add_para(
    'Customer pages and admin pages share common configuration and helper functions, but authentication is separate. '
    'Guest users may add products to the cart using session ID; after login, guest cart items are merged into the customer cart.',
    align='justify'
)

doc.add_heading('3.2 Module Description', level=2)

doc.add_heading('3.2.1 Admin Module', level=3)
add_bullet('Authentication: registration, login, secure logout, profile update, change password')
add_bullet('Dashboard: total products, categories, orders, customers, sales, recent orders, chart')
add_bullet('Category Management: add, edit, delete, view, image upload')
add_bullet('Product Management: add, edit, delete, view, images, category assign, stock, price & discount')
add_bullet('Order Management: view list/details, update status, cancel, completed orders')
add_bullet('Customer Management: view list/details, delete customer')
add_bullet('Sales Management: daily, monthly, and yearly reports')
add_bullet('Contact Messages: view and delete customer messages')

doc.add_heading('3.2.2 Customer Module', level=3)
add_bullet('Home page with hero banner, featured products, categories, bestsellers, offers, testimonials, newsletter')
add_bullet('Shop page with category filter, price filter, search, and sorting')
add_bullet('Single product page with images, description, price, stock, add to cart, related products')
add_bullet('Cart and Checkout with shipping address and order summary')
add_bullet('Customer auth and My Account (profile, orders, addresses, password)')
add_bullet('Informational pages: About, Contact, FAQ, Privacy, Terms, Returns')

doc.add_heading('3.3 Data Flow Diagram (DFD)', level=2)
add_para(
    'A Data Flow Diagram shows how data moves between the user, system processes, and data stores. '
    'The following description represents Level-0 and Level-1 flow for The Happy Oven.',
    align='justify'
)

add_para('Level-0 (Context Diagram)', bold=True, space_after=4)
add_para(
    'External entities: Customer and Admin. The central process is “Happy Oven E-Commerce System”. '
    'Customer sends registration/login details, cart actions, orders, and contact messages. '
    'Admin sends product/category/order updates and receives reports. The system stores data in MySQL.',
    align='justify'
)

add_para('Level-1 Major Processes', bold=True, space_after=4)
add_table(
    ['Process ID', 'Process Name', 'Input', 'Output / Data Store'],
    [
        ['1.0', 'Customer Authentication', 'Email, Password', 'Customers table / Session'],
        ['2.0', 'Browse Catalogue', 'Category, Search, Filters', 'Products, Categories'],
        ['3.0', 'Cart Management', 'Product ID, Quantity', 'Cart table'],
        ['4.0', 'Place Order', 'Shipping + Cart items', 'Orders, Order Items'],
        ['5.0', 'Admin Catalogue Mgmt', 'Product/Category forms', 'Products, Categories'],
        ['6.0', 'Order Processing', 'Status update', 'Orders table'],
        ['7.0', 'Reports & Messages', 'Date filters', 'Sales view, Contact Messages'],
    ]
)

add_para(
    'Suggested diagram for the report: draw Customer and Admin as rectangles, processes as circles/rounded boxes, '
    'and data stores (D1 Products, D2 Categories, D3 Cart, D4 Orders, D5 Customers, D6 Messages) as open rectangles. '
    'Connect them with labeled arrows such as “login request”, “product list”, “place order”, and “update status”.',
    align='justify', italic=True
)

doc.add_heading('3.4 Entity Relationship (ER) Diagram', level=2)
add_para(
    'The database is designed with clear one-to-many relationships. The main entities and relationships are:',
    align='justify'
)
add_bullet('One Category has many Products')
add_bullet('One Customer has many Addresses, Cart items, and Orders')
add_bullet('One Order has many Order Items')
add_bullet('One Product can appear in many Cart rows and many Order Items')
add_bullet('Admin is an independent entity for backend login')
add_bullet('Contact Messages and Newsletter are independent communication tables')
add_bullet('Testimonials store customer feedback shown on the home page')

add_para('ER relationship summary:', bold=True, space_after=4)
add_table(
    ['Entity A', 'Relationship', 'Entity B', 'Cardinality'],
    [
        ['categories', 'contains', 'products', '1 : N'],
        ['customers', 'owns', 'addresses', '1 : N'],
        ['customers', 'has', 'cart', '1 : N'],
        ['customers', 'places', 'orders', '1 : N'],
        ['orders', 'includes', 'order_items', '1 : N'],
        ['products', 'listed in', 'order_items', '1 : N'],
        ['products', 'added to', 'cart', '1 : N'],
    ]
)
add_para(
    'For the printed report, draw rectangles for each entity with key attributes (primary key underlined) and diamond '
    'shapes for relationships. Mark foreign keys clearly on the “many” side.',
    align='justify', italic=True
)

doc.add_heading('3.5 Use Case Overview', level=2)
add_para('Customer use cases:', bold=True, space_after=4)
add_bullet('Register / Login / Logout')
add_bullet('Browse and search products')
add_bullet('Manage cart and checkout')
add_bullet('View order history and update profile')
add_bullet('Submit contact form and subscribe to newsletter')

add_para('Admin use cases:', bold=True, space_after=4)
add_bullet('Login to admin panel')
add_bullet('Manage categories and products')
add_bullet('Process orders and update status')
add_bullet('View customers and sales reports')
add_bullet('Read/delete contact messages and update admin profile')

doc.add_heading('3.6 Folder Structure', level=2)
add_para(
    'The project is organized into separate folders so that code remains clean and easy to maintain:',
    align='justify'
)
add_para(
    'the-happy-oven/\n'
    '├── admin/              Admin panel pages and assets\n'
    '├── ajax/               AJAX handlers (cart, newsletter)\n'
    '├── assets/images/      Placeholders and hero graphics\n'
    '├── config/             Database and site configuration\n'
    '├── css/                Front-end stylesheet\n'
    '├── database/           SQL schema and seed data\n'
    '├── docs/               Project documentation\n'
    '├── includes/           Header, footer, helpers, product card\n'
    '├── js/                 jQuery / JavaScript files\n'
    '├── images/             Extra image resources\n'
    '├── uploads/            Uploaded product and category images\n'
    '├── view/               View-related placeholders\n'
    '├── index.php, shop.php, product.php, cart.php, checkout.php\n'
    '├── login.php, register.php, account.php, about.php, contact.php\n'
    '└── faq.php, privacy.php, terms.php, returns.php',
    size=10
)

page_break()

# ============================================================
# 8. DATA DICTIONARY
# ============================================================
doc.add_heading('4. DATA DICTIONARY', level=1)
add_para(
    'This section describes the database tables used in The Happy Oven system. '
    'Database name: happy_oven.',
    align='justify'
)

doc.add_heading('4.1 Table: admins', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Admin unique ID'],
        ['name', 'VARCHAR(100)', '', 'Admin full name'],
        ['email', 'VARCHAR(150)', 'UQ', 'Login email'],
        ['password', 'VARCHAR(255)', '', 'Hashed password'],
        ['phone', 'VARCHAR(20)', '', 'Contact number'],
        ['image', 'VARCHAR(255)', '', 'Profile image (optional)'],
        ['reset_token', 'VARCHAR(255)', '', 'Password reset token'],
        ['reset_expires', 'DATETIME', '', 'Token expiry time'],
        ['created_at', 'TIMESTAMP', '', 'Record created time'],
        ['updated_at', 'TIMESTAMP', '', 'Last update time'],
    ]
)

doc.add_heading('4.2 Table: customers', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Customer unique ID'],
        ['name', 'VARCHAR(100)', '', 'Customer name'],
        ['email', 'VARCHAR(150)', 'UQ', 'Login email'],
        ['password', 'VARCHAR(255)', '', 'Hashed password'],
        ['phone', 'VARCHAR(20)', '', 'Mobile number'],
        ['image', 'VARCHAR(255)', '', 'Profile image'],
        ['status', 'TINYINT(1)', '', '1 = active, 0 = inactive'],
        ['created_at', 'TIMESTAMP', '', 'Registration date'],
        ['updated_at', 'TIMESTAMP', '', 'Last update'],
    ]
)

doc.add_heading('4.3 Table: addresses', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Address ID'],
        ['customer_id', 'INT', 'FK', 'References customers.id'],
        ['label', 'VARCHAR(50)', '', 'Home / Office / Shipping'],
        ['address_line1', 'VARCHAR(255)', '', 'Street address'],
        ['city', 'VARCHAR(100)', '', 'City name'],
        ['state', 'VARCHAR(100)', '', 'State name'],
        ['pincode', 'VARCHAR(20)', '', 'Postal code'],
        ['is_default', 'TINYINT(1)', '', 'Default address flag'],
    ]
)

doc.add_heading('4.4 Table: categories', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Category ID'],
        ['name', 'VARCHAR(100)', '', 'Category name'],
        ['slug', 'VARCHAR(120)', 'UQ', 'URL-friendly slug'],
        ['description', 'TEXT', '', 'Category description'],
        ['image', 'VARCHAR(255)', '', 'Category image file'],
        ['status', 'TINYINT(1)', '', 'Active / Inactive'],
    ]
)

doc.add_heading('4.5 Table: products', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Product ID'],
        ['category_id', 'INT', 'FK', 'References categories.id'],
        ['name', 'VARCHAR(150)', '', 'Product name'],
        ['slug', 'VARCHAR(180)', 'UQ', 'Product URL slug'],
        ['description', 'TEXT', '', 'Full description'],
        ['short_description', 'VARCHAR(500)', '', 'Short summary'],
        ['price', 'DECIMAL(10,2)', '', 'Original price'],
        ['discount_price', 'DECIMAL(10,2)', '', 'Offer price'],
        ['stock', 'INT', '', 'Available quantity'],
        ['image', 'VARCHAR(255)', '', 'Main product image'],
        ['image2 / image3', 'VARCHAR(255)', '', 'Additional images'],
        ['is_featured', 'TINYINT(1)', '', 'Featured flag'],
        ['is_bestseller', 'TINYINT(1)', '', 'Bestseller flag'],
        ['status', 'TINYINT(1)', '', 'Active / Inactive'],
    ]
)

doc.add_heading('4.6 Table: cart', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Cart row ID'],
        ['customer_id', 'INT', 'FK', 'Logged-in customer (nullable)'],
        ['session_id', 'VARCHAR(100)', '', 'Guest session ID'],
        ['product_id', 'INT', 'FK', 'References products.id'],
        ['quantity', 'INT', '', 'Item quantity'],
    ]
)

doc.add_heading('4.7 Table: orders', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Order ID'],
        ['order_number', 'VARCHAR(30)', 'UQ', 'Unique order number'],
        ['customer_id', 'INT', 'FK', 'References customers.id'],
        ['shipping_*', 'various', '', 'Name, phone, email, address, city, state, pincode'],
        ['subtotal', 'DECIMAL(10,2)', '', 'Items total'],
        ['shipping_cost', 'DECIMAL(10,2)', '', 'Delivery charge'],
        ['total', 'DECIMAL(10,2)', '', 'Grand total'],
        ['payment_method', 'VARCHAR(50)', '', 'COD (default)'],
        ['status', 'ENUM', '', 'pending / confirmed / processing / shipped / delivered / cancelled / completed'],
        ['notes', 'TEXT', '', 'Customer order notes'],
    ]
)

doc.add_heading('4.8 Table: order_items', level=2)
add_table(
    ['Field', 'Type', 'Key', 'Description'],
    [
        ['id', 'INT', 'PK', 'Order item ID'],
        ['order_id', 'INT', 'FK', 'References orders.id'],
        ['product_id', 'INT', 'FK', 'References products.id'],
        ['product_name', 'VARCHAR(150)', '', 'Product name snapshot'],
        ['price', 'DECIMAL(10,2)', '', 'Unit price at purchase'],
        ['quantity', 'INT', '', 'Ordered quantity'],
        ['total', 'DECIMAL(10,2)', '', 'Line total'],
    ]
)

doc.add_heading('4.9 Other Tables', level=2)
add_para(
    'contact_messages – stores name, email, phone, subject, message, and read status from the Contact Us form. '
    'newsletter – stores subscriber emails. '
    'testimonials – stores customer reviews shown on the home page.',
    align='justify'
)

page_break()

# ============================================================
# 9. IMPLEMENTATION
# ============================================================
doc.add_heading('5. IMPLEMENTATION', level=1)
add_para(
    'This chapter explains how the planned modules were implemented in code and how the system looks in practice. '
    'The application runs locally on XAMPP. Database connection settings are kept in config/config.php '
    '(host, port, username, password, and database name).',
    align='justify'
)

doc.add_heading('5.1 Admin Panel Features (Implemented)', level=2)
add_para(
    'The admin panel is available at /admin. Default login used for demonstration: '
    'admin@happyoven.com / admin123.',
    align='justify'
)
add_bullet('Secure login and registration with password hashing (password_hash / password_verify)')
add_bullet('Dashboard cards for products, categories, orders, customers, and total sales')
add_bullet('Sales line chart for the last 7 days using Chart.js')
add_bullet('Low stock alert list for products with limited quantity')
add_bullet('Full CRUD for categories and products, including image upload')
add_bullet('Order detail page with status update and stock restore on cancellation')
add_bullet('Customer list with detail view and optional delete')
add_bullet('Daily / monthly / yearly sales report filters')
add_bullet('Inbox for contact messages with read/delete actions')
add_bullet('Admin profile update and password change')

doc.add_heading('5.2 Customer Website Features (Implemented)', level=2)
add_para(
    'The storefront uses a bakery-themed UI with Bootstrap 5 components and custom CSS variables for cream, brown, '
    'orange, and yellow tones.',
    align='justify'
)
add_bullet('Attractive hero banner and homepage sections for featured, popular, bestseller, and offer products')
add_bullet('Shop page filters (category, price range), search box, and sorting options')
add_bullet('Product detail page with stock status, quantity selector, and related products')
add_bullet('AJAX add-to-cart with cart badge update')
add_bullet('Checkout with saved address support, CSRF token, and COD payment')
add_bullet('My Account tabs for profile, order history, addresses, and password')
add_bullet('About Us story/mission content and Contact page with form + Google Map embed')
add_bullet('FAQ accordion and policy pages for privacy, terms, and returns')

doc.add_heading('5.3 Security Practices Used', level=2)
add_bullet('PDO prepared statements to reduce SQL injection risk')
add_bullet('Password hashing for admin and customer accounts')
add_bullet('Session-based authentication checks (requireAdmin / requireCustomer)')
add_bullet('CSRF tokens on sensitive forms such as checkout and account updates')
add_bullet('Input cleaning with htmlspecialchars for output display')
add_bullet('File upload type and size checks for product/category images')

doc.add_heading('5.4 Screenshots', level=2)
add_para(
    'Insert actual screenshots of the running application in this section while preparing the final printed report. '
    'Recommended screenshots are listed below. Capture them from the browser and paste each image with a short caption.',
    align='justify', italic=True
)

screenshots = [
    'Home Page – Hero banner and featured products',
    'Popular Categories section with category images',
    'Shop Page – product grid with filters',
    'Single Product Page – details and Add to Cart',
    'Shopping Cart Page',
    'Checkout Page with shipping form',
    'Customer Login / Registration pages',
    'My Account – Order History',
    'About Us and Contact Us pages',
    'Admin Login Page',
    'Admin Dashboard with statistics and chart',
    'Admin Products List and Product Form',
    'Admin Categories List',
    'Admin Orders List and Order Detail',
    'Admin Sales Report page',
    'Admin Contact Messages page',
]
for i, s in enumerate(screenshots, 1):
    add_para(f'Figure 5.{i}: {s}', bold=True, space_after=2)
    add_para('[Insert screenshot here]', align='center', italic=True, space_after=14)

page_break()

# ============================================================
# 10. TESTING
# ============================================================
doc.add_heading('6. TESTING', level=1)

doc.add_heading('6.1 Testing Strategy', level=2)
add_para(
    'Testing was performed manually on the local XAMPP environment using Google Chrome. '
    'The focus was on functional testing of customer and admin modules, form validation, and basic responsive checks. '
    'Each major feature was tested with valid and invalid inputs wherever applicable.',
    align='justify'
)

doc.add_heading('6.2 Test Cases and Results', level=2)

add_para('A. Customer Module Test Cases', bold=True, space_after=6)
add_table(
    ['TC ID', 'Test Case', 'Steps / Input', 'Expected Result', 'Actual Result', 'Status'],
    [
        ['TC-01', 'Customer Registration', 'Enter valid name, email, password', 'Account created and session started', 'Account created successfully', 'Pass'],
        ['TC-02', 'Registration with existing email', 'Use already registered email', 'Error message shown', 'Duplicate email rejected', 'Pass'],
        ['TC-03', 'Customer Login', 'Correct email and password', 'Redirect to My Account', 'Login successful', 'Pass'],
        ['TC-04', 'Invalid Login', 'Wrong password', 'Error: invalid credentials', 'Error displayed', 'Pass'],
        ['TC-05', 'Add to Cart (guest)', 'Click Add to Cart on product', 'Item added; badge updates', 'Cart updated via AJAX', 'Pass'],
        ['TC-06', 'Update cart quantity', 'Change qty and update', 'Line total recalculated', 'Quantity updated', 'Pass'],
        ['TC-07', 'Checkout without login', 'Open checkout.php as guest', 'Redirect to login', 'Login required', 'Pass'],
        ['TC-08', 'Place Order (COD)', 'Fill shipping form and submit', 'Order created; cart cleared', 'Order placed with order number', 'Pass'],
        ['TC-09', 'Shop search & filter', 'Search name / select category', 'Matching products listed', 'Filters work correctly', 'Pass'],
        ['TC-10', 'Contact form', 'Submit valid contact message', 'Message saved for admin', 'Saved in contact_messages', 'Pass'],
    ]
)

add_para('B. Admin Module Test Cases', bold=True, space_after=6)
add_table(
    ['TC ID', 'Test Case', 'Steps / Input', 'Expected Result', 'Actual Result', 'Status'],
    [
        ['TC-11', 'Admin Login', 'admin@happyoven.com / admin123', 'Dashboard opens', 'Login successful', 'Pass'],
        ['TC-12', 'Add Category', 'Enter name + optional image', 'Category appears in list', 'Category created', 'Pass'],
        ['TC-13', 'Add Product', 'Fill product form with price/stock', 'Product visible on shop', 'Product saved', 'Pass'],
        ['TC-14', 'Edit Product stock/price', 'Update values and save', 'Changes reflected on front end', 'Updated correctly', 'Pass'],
        ['TC-15', 'Update Order Status', 'Change pending → confirmed', 'Status badge updates', 'Status saved', 'Pass'],
        ['TC-16', 'Cancel Order', 'Set status to cancelled', 'Stock restored', 'Stock increased', 'Pass'],
        ['TC-17', 'Sales Report filter', 'Select daily/monthly/yearly', 'Matching sales shown', 'Report generated', 'Pass'],
        ['TC-18', 'Delete Contact Message', 'Click delete on message', 'Message removed', 'Deleted successfully', 'Pass'],
        ['TC-19', 'Change Admin Password', 'Enter current + new password', 'Password updated', 'Login works with new password', 'Pass'],
        ['TC-20', 'Unauthorized admin access', 'Open /admin/index.php without login', 'Redirect to admin login', 'Redirect working', 'Pass'],
    ]
)

add_para(
    'Overall, the tested features behaved as expected. Minor UI adjustments can still be made based on feedback, '
    'but the core business flow from browsing to order placement and admin processing is working.',
    align='justify'
)

page_break()

# ============================================================
# 11. CONCLUSION & FUTURE SCOPE
# ============================================================
doc.add_heading('7. CONCLUSION & FUTURE SCOPE', level=1)

doc.add_heading('7.1 Conclusion', level=2)
add_para(
    'The Happy Oven bakery e-commerce website was successfully designed and developed using Core PHP, MySQL, '
    'HTML5, CSS3, Bootstrap 5, JavaScript, and jQuery. The system provides a complete online ordering experience '
    'for customers and a practical management panel for the bakery admin.',
    align='justify'
)
add_para(
    'Through this project, important software engineering steps were followed — understanding the problem, '
    'analyzing feasibility, designing data flow and database structure, implementing modules, and testing major cases. '
    'The final result is a responsive, branded, and maintainable web application that can be used by a real bakery '
    'with only small configuration changes.',
    align='justify'
)

doc.add_heading('7.2 Future Scope', level=2)
add_para('The project can be extended in the following ways:', align='justify')
add_bullet('Online payment integration (UPI, cards, wallets) using Razorpay / PayU / Stripe')
add_bullet('Forgot password via email OTP / reset link for admin and customers')
add_bullet('Order invoice PDF download and email notifications')
add_bullet('Product reviews and ratings by verified buyers')
add_bullet('Coupon / promo code system for festival offers')
add_bullet('Multi-language or multi-branch support')
add_bullet('Advanced analytics such as top-selling products and customer retention charts')
add_bullet('Progressive Web App (PWA) support for a more app-like mobile experience')

page_break()

# ============================================================
# REFERENCES
# ============================================================
doc.add_heading('REFERENCES', level=1)
add_numbered('PHP Manual – https://www.php.net/manual/en/')
add_numbered('MySQL Documentation – https://dev.mysql.com/doc/')
add_numbered('Bootstrap 5 Documentation – https://getbootstrap.com/docs/5.3/')
add_numbered('jQuery API Documentation – https://api.jquery.com/')
add_numbered('MDN Web Docs (HTML/CSS/JavaScript) – https://developer.mozilla.org/')
add_numbered('Chart.js Documentation – https://www.chartjs.org/docs/')
add_numbered('Pressman, R. S. – Software Engineering: A Practitioner’s Approach')
add_numbered('Project source code and database schema – The Happy Oven local repository')

add_para('')
add_para('— End of Project Report —', align='center', bold=True, space_after=12)

doc.save(OUTPUT)
print('CREATED:', OUTPUT)
print('SIZE_KB:', round(os.path.getsize(OUTPUT) / 1024, 1))
