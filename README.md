# 🎯 SmartDesk AI - Intelligent Support Ticket Management System

![Laravel](https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php)
![Livewire](https://img.shields.io/badge/Livewire-3.x-FB70A9?style=for-the-badge&logo=livewire)
![AI](https://img.shields.io/badge/AI-Gemini-4285F4?style=for-the-badge&logo=google)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

---

## 📋 Table of Contents

1. [Screenshots](#-screenshots)
2. [Project Overview](#-project-overview)
3. [Key Features](#-key-features)
4. [Tech Stack](#-tech-stack)
5. [Project Architecture](#-project-architecture)
6. [Installation Guide](#-installation-guide)
7. [Configuration](#-configuration)
8. [Database Schema](#-database-schema)
9. [User Roles & Permissions](#-user-roles--permissions)
10. [Features Deep Dive](#-features-deep-dive)
11. [API Integration](#-api-integration)
12. [File Structure](#-file-structure)
13. [Usage Guide](#-usage-guide)
14. [Testing](#-testing)
15. [Contributing](#-contributing)
16. [License](#-license)

---

## 📸 Screenshots

Get a glimpse of SmartDesk AI's modern, intuitive interface:

### 🔐 Login Page
<div align="center">
  <img src="screenshots/login.png" alt="SmartDesk AI Login Page" width="800">
  <p><em>Sleek authentication with social login options</em></p>
</div>

### 🏠 Dashboard
<div align="center">
  <img src="screenshots/dashboard.png" alt="SmartDesk AI Dashboard" width="800">
  <p><em>Modern glassmorphism design with feature cards</em></p>
</div>

### 🤖 AI Chatbot (Startify AI)
<div align="center">
  <img src="screenshots/ai-chatbot.png" alt="Startify AI Chatbot Interface" width="800">
  <p><em>Interactive AI assistant for instant support</em></p>
</div>

---

## 🎯 Project Overview

**SmartDesk AI** is a modern, AI-powered customer support and ticket management system built with Laravel 12. It leverages the power of Google's Gemini AI to provide intelligent features like sentiment analysis, automated reply generation, and an interactive AI chatbot for customer support.

### 🎨 Design Philosophy

- **Modern UI/UX**: Glassmorphism design with dark mode aesthetics
- **AI-First Approach**: Integrated AI capabilities throughout the workflow
- **Role-Based Access**: Separate dashboards for customers, agents, and administrators
- **Real-Time Features**: Live updates using Livewire
- **Scalable Architecture**: Built with enterprise-level patterns

---

## ✨ Key Features

### 🤖 AI-Powered Features

1. **AI Chatbot (Startify AI)**
   - Interactive conversational support
   - Context-aware responses
   - Automatic ticket creation from chat
   - Multi-turn conversation memory
   - Priority detection

2. **Sentiment Analysis**
   - Automatic analysis of ticket content
   - Positive/Neutral/Negative classification
   - Sentiment score (-1.0 to 1.0)
   - Visual indicators in ticket dashboard

3. **AI Reply Generation**
   - Automated response suggestions for agents
   - Context-aware replies based on ticket history
   - Professional tone and formatting
   - One-click AI assistance

### 🎫 Ticket Management

1. **Complete Ticket Lifecycle**
   - Create, view, update, and resolve tickets
   - Status workflow: Open → In Progress → Waiting → Resolved → Closed
   - Priority levels: Low, Medium, High
   - Category-based organization

2. **Advanced Ticket Features**
   - File attachments support
   - Internal notes for agent collaboration
   - Activity log tracking
   - Ticket assignment system
   - SLA (Service Level Agreement) tracking

3. **Real-Time Collaboration**
   - Message threading
   - Agent assignment
   - Status transitions
   - Automatic notifications

### 👥 User Management

1. **Role-Based Access Control (RBAC)**
   - **Customer**: Create and track tickets
   - **Support Agent**: Handle assigned tickets, use AI tools
   - **Support Manager**: Oversee team performance, advanced features
   - **Admin**: Full system access, user management

2. **Authentication & Security**
   - Laravel Breeze authentication
   - Password reset functionality
   - Secure session management
   - CSRF protection

### 📊 Admin Dashboard

1. **User Management**
   - View all users
   - Assign roles and permissions
   - User activity tracking

2. **Knowledge Base Management**
   - Create, edit, and delete articles
   - Category organization
   - SEO-friendly slugs
   - Rich text editor support

3. **SLA Policies**
   - Define response and resolution times
   - Priority-based SLA rules
   - Automatic breach detection
   - SLA compliance reporting

### 📈 Agent Features

1. **Agent Dashboard**
   - Ticket overview and statistics
   - My tickets view
   - Queue management
   - Performance metrics

2. **Performance Tracking**
   - Response time metrics
   - Resolution rate
   - Ticket volume statistics
   - Personal performance dashboard

### 📚 Help Center

- Self-service knowledge base
- Searchable articles
- Category-based navigation
- User-friendly interface

### 🌐 Multi-Language Support

- Language switcher functionality
- Localization ready
- Extensible language files

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 12.x
- **PHP Version**: 8.2+
- **Database**: SQLite (configurable for MySQL/PostgreSQL)
- **Queue System**: Database driver
- **Cache**: Database driver
- **Session**: Database driver

### Frontend
- **UI Framework**: Livewire 3.x + Volt
- **Build Tool**: Vite
- **Styling**: Tailwind CSS
- **JavaScript**: Alpine.js (via Livewire)
- **Icons**: Heroicons

### AI Integration
- **AI Provider**: Google Gemini AI
- **API Client**: openai-php/laravel
- **Model**: gemini-flash-latest

### Development Tools
- **Testing**: PHPUnit 11.x
- **Code Quality**: Laravel Pint
- **Debugging**: Laravel Pail
- **Package Manager**: Composer 2.x

---

## 🏗️ Project Architecture

### MVC Pattern

SmartDesk follows the Model-View-Controller (MVC) pattern:

```
┌─────────────┐
│   Routes    │ ──→ Define application endpoints
└─────────────┘
      │
      ▼
┌─────────────┐
│ Controllers │ ──→ Handle HTTP requests
└─────────────┘
      │
      ├────────────────────┐
      ▼                    ▼
┌─────────────┐      ┌─────────────┐
│   Models    │      │  Services   │
│  (Eloquent) │      │  (Business) │
└─────────────┘      └─────────────┘
      │                    │
      └────────┬───────────┘
               ▼
         ┌─────────────┐
         │    Views    │ ──→ Blade templates
         │  (Livewire) │
         └─────────────┘
```

### Service Layer

- **AiService**: Centralized AI operations (Gemini API)
- **Business Logic**: Separated from controllers
- **Reusable Components**: DRY principle

### Database Architecture

- **Migrations**: Version-controlled schema
- **Eloquent ORM**: Active Record pattern
- **Relationships**: One-to-Many, Many-to-Many
- **Soft Deletes**: Data preservation

---

## 📦 Installation Guide

### Prerequisites

Before you begin, ensure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js (v18+) and NPM
- SQLite (or MySQL/PostgreSQL)
- Git

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/smart-desk.git
cd smart-desk
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup

```bash
# Create SQLite database (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed the database (optional)
php artisan db:seed
```

### Step 5: Build Assets

```bash
# Development build
npm run dev

# Production build (for deployment)
npm run build
```

### Step 6: Start the Development Server

```bash
# Start Laravel development server
php artisan serve

# In a separate terminal, start Vite dev server
npm run dev
```

The application will be available at `http://localhost:8000`

### Step 7: Create Admin User (Optional)

```bash
php artisan tinker
```

Then in the Tinker console:

```php
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@smartdesk.com',
    'password' => bcrypt('password'),
]);

$adminRole = \App\Models\Role::create(['name' => 'admin']);
$user->roles()->attach($adminRole);
```

---

## ⚙️ Configuration

### Environment Variables

Edit your `.env` file with the following configurations:

```env
# Application
APP_NAME="SmartDesk AI"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite)
DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database.sqlite

# For MySQL/PostgreSQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=smartdesk
# DB_USERNAME=root
# DB_PASSWORD=

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="support@smartdesk.com"
MAIL_FROM_NAME="${APP_NAME}"

# AI Configuration (Google Gemini)
GEMINI_API_KEY=your_gemini_api_key_here

# Queue
QUEUE_CONNECTION=database

# Cache
CACHE_STORE=database

# Session
SESSION_DRIVER=database
SESSION_LIFETIME=120
```

### Getting a Gemini API Key

1. Visit [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Sign in with your Google account
3. Create a new API key
4. Copy the key to your `.env` file as `GEMINI_API_KEY`

---

## 🗄️ Database Schema

### Core Tables

#### 1. **users**
```sql
- id (primary key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp)
- password (string)
- remember_token (string)
- created_at, updated_at (timestamps)
```

#### 2. **roles**
```sql
- id (primary key)
- name (string, unique)
- created_at, updated_at (timestamps)
```

#### 3. **permissions**
```sql
- id (primary key)
- name (string, unique)
- created_at, updated_at (timestamps)
```

#### 4. **role_user** (Pivot Table)
```sql
- role_id (foreign key → roles)
- user_id (foreign key → users)
```

#### 5. **permission_role** (Pivot Table)
```sql
- permission_id (foreign key → permissions)
- role_id (foreign key → roles)
```

### Ticket System Tables

#### 6. **tickets**
```sql
- id (primary key)
- title (string)
- description (text)
- status (enum: open, in_progress, waiting, resolved, closed)
- priority (enum: low, medium, high)
- category (string)
- user_id (foreign key → users)
- assigned_to (foreign key → users, nullable)
- resolved_at (timestamp, nullable)
- sla_policy_id (foreign key → sla_policies, nullable)
- response_due_at (timestamp, nullable)
- resolution_due_at (timestamp, nullable)
- is_response_breached (boolean)
- is_resolution_breached (boolean)
- sentiment (string, nullable)
- sentiment_score (decimal, nullable)
- created_at, updated_at (timestamps)
```

#### 7. **ticket_messages**
```sql
- id (primary key)
- ticket_id (foreign key → tickets)
- user_id (foreign key → users)
- message (text)
- is_internal (boolean) - for agent notes
- created_at, updated_at (timestamps)
```

#### 8. **ticket_attachments**
```sql
- id (primary key)
- ticket_id (foreign key → tickets)
- filename (string)
- filepath (string)
- filesize (integer)
- mime_type (string)
- uploaded_by (foreign key → users)
- created_at, updated_at (timestamps)
```

#### 9. **ticket_activity_logs**
```sql
- id (primary key)
- ticket_id (foreign key → tickets)
- user_id (foreign key → users)
- event_type (string) - e.g., 'status_changed', 'assigned', 'message_added'
- description (text)
- metadata (json, nullable) - additional context
- created_at, updated_at (timestamps)
```

### Knowledge Base Tables

#### 10. **knowledge_base_articles**
```sql
- id (primary key)
- title (string)
- slug (string, unique)
- content (text)
- category (string)
- is_published (boolean)
- views_count (integer)
- created_by (foreign key → users)
- created_at, updated_at (timestamps)
```

### SLA Tables

#### 11. **sla_policies**
```sql
- id (primary key)
- name (string)
- description (text, nullable)
- priority (enum: low, medium, high)
- response_time_minutes (integer) - first response SLA
- resolution_time_minutes (integer) - resolution SLA
- is_active (boolean)
- created_at, updated_at (timestamps)
```

### AI Chat Tables

#### 12. **chat_messages**
```sql
- id (primary key)
- user_id (foreign key → users)
- role (enum: user, assistant, system)
- content (text)
- metadata (json, nullable) - ticket data, etc.
- created_at, updated_at (timestamps)
```

---

## 👥 User Roles & Permissions

### Role Hierarchy

```
┌─────────────────┐
│      Admin      │  ──→ Full system access
└─────────────────┘
        │
        ▼
┌─────────────────┐
│ Support Manager │  ──→ Team management + all agent features
└─────────────────┘
        │
        ▼
┌─────────────────┐
│ Support Agent   │  ──→ Handle tickets, use AI tools
└─────────────────┘
        │
        ▼
┌─────────────────┐
│    Customer     │  ──→ Create and track own tickets
└─────────────────┘
```

### Permission Matrix

| Feature | Customer | Agent | Manager | Admin |
|---------|----------|-------|---------|-------|
| Create Ticket | ✅ | ✅ | ✅ | ✅ |
| View Own Tickets | ✅ | ✅ | ✅ | ✅ |
| View All Tickets | ❌ | ✅ | ✅ | ✅ |
| Assign Tickets | ❌ | ✅ | ✅ | ✅ |
| Change Status | ❌ | ✅ | ✅ | ✅ |
| Internal Notes | ❌ | ✅ | ✅ | ✅ |
| AI Reply Generator | ❌ | ✅ | ✅ | ✅ |
| Sentiment Analysis | ❌ | ✅ | ✅ | ✅ |
| Performance Dashboard | ❌ | ✅ | ✅ | ✅ |
| User Management | ❌ | ❌ | ❌ | ✅ |
| KB Management | ❌ | ❌ | ✅ | ✅ |
| SLA Management | ❌ | ❌ | ✅ | ✅ |
| System Settings | ❌ | ❌ | ❌ | ✅ |

---

## 🔍 Features Deep Dive

### 1. AI Chatbot (Startify AI)

**File**: `app/Http/Controllers/AiChatController.php`

The AI chatbot provides conversational support with the ability to create tickets automatically.

**Key Capabilities:**

- **Context Retention**: Maintains conversation history per user
- **Smart Actions**: Detects when user wants to create a ticket
- **JSON Response Parsing**: Extracts structured data from AI responses
- **Error Handling**: Graceful fallbacks when AI is unavailable

**Usage Flow:**

1. User navigates to `/ai-chat`
2. User types a message
3. System sends conversation history to Gemini AI
4. AI responds with either:
   - Normal conversational response
   - JSON action for ticket creation: `{"action": "create_ticket", "title": "...", "description": "...", "priority": "medium"}`
5. Frontend detects JSON and creates ticket automatically

**Code Example:**

```php
public function sendMessage(Request $request)
{
    $userMessage = $request->input('message');
    
    // Store user message
    ChatMessage::create([
        'user_id' => auth()->id(),
        'role' => 'user',
        'content' => $userMessage,
    ]);
    
    // Get conversation history
    $messages = ChatMessage::where('user_id', auth()->id())
        ->latest()
        ->take(10)
        ->get()
        ->reverse()
        ->map(fn($m) => ['role' => $m->role, 'content' => $m->content])
        ->toArray();
    
    // Call AI service
    $aiService = new \App\Services\AiService();
    $aiReply = $aiService->chat($messages);
    
    // Store AI response
    ChatMessage::create([
        'user_id' => auth()->id(),
        'role' => 'assistant',
        'content' => $aiReply,
    ]);
    
    return response()->json(['reply' => $aiReply]);
}
```

### 2. Sentiment Analysis

**File**: `app/Services/AiService.php`

Automatically analyzes the emotional tone of ticket content.

**Features:**

- **Real-time Analysis**: Triggered on ticket creation
- **Visual Indicators**: Color-coded badges (green/yellow/red)
- **Scoring System**: -1.0 (very negative) to +1.0 (very positive)
- **Agent Insights**: Helps prioritize tickets needing immediate attention

**Implementation:**

```php
public function analyzeSentiment(string $text): array
{
    $prompt = 'Analyze the sentiment of the following support ticket text. 
               Return JSON with keys: "sentiment" (enum: positive, neutral, negative) 
               and "score" (float between -1.0 and 1.0). Text: ' . $text;

    $response = $this->callGemini($prompt, true);

    if ($response) {
        $data = json_decode($response, true);
        return [
            'sentiment' => $data['sentiment'] ?? 'neutral',
            'score' => $data['score'] ?? 0.0
        ];
    }

    return ['sentiment' => 'neutral', 'score' => 0.0];
}
```

### 3. SLA Management

**Files**: 
- `app/Models/SlaPolicy.php`
- Migrations: `2025_12_18_184049_create_sla_policies_table.php`

**Features:**

- **Priority-Based Policies**: Different SLAs for low/medium/high priority tickets
- **Time Tracking**: 
  - Response Time: Time to first agent response
  - Resolution Time: Time to ticket closure
- **Breach Detection**: Automatic flagging of SLA violations
- **Visual Warnings**: Color-coded indicators for approaching deadlines

**SLA Calculation:**

```php
// Example SLA policy
Priority: High
Response Time: 1 hour (60 minutes)
Resolution Time: 4 hours (240 minutes)

// Ticket created at: 2025-12-19 10:00:00
// Response due at: 2025-12-19 11:00:00
// Resolution due at: 2025-12-19 14:00:00
```

### 4. Ticket Workflow

**File**: `app/Models/Ticket.php`

**Status Transitions:**

```
┌──────┐
│ Open │ ────────────────┐
└──────┘                 │
   │                     │
   ▼                     ▼
┌──────────────┐    ┌────────┐
│ In Progress  │──→│ Closed │
└──────────────┘    └────────┘
   │       │             ▲
   │       ▼             │
   │  ┌─────────┐        │
   │  │ Waiting │        │
   │  └─────────┘        │
   │       │             │
   ▼       ▼             │
┌──────────────┐         │
│  Resolved    │─────────┘
└──────────────┘
```

**Validation Logic:**

```php
public function canTransitionTo($newStatus)
{
    $transitions = [
        self::STATUS_OPEN => [self::STATUS_IN_PROGRESS, self::STATUS_CLOSED],
        self::STATUS_IN_PROGRESS => [self::STATUS_WAITING, self::STATUS_RESOLVED, self::STATUS_OPEN],
        self::STATUS_WAITING => [self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED],
        self::STATUS_RESOLVED => [self::STATUS_CLOSED, self::STATUS_OPEN],
        self::STATUS_CLOSED => [self::STATUS_OPEN],
    ];

    return in_array($newStatus, $transitions[$this->status] ?? []);
}
```

### 5. Knowledge Base

**File**: `app/Http/Controllers/Admin/KnowledgeBaseController.php`

**Features:**

- **SEO-Friendly URLs**: Automatic slug generation
- **Rich Content**: Full HTML support
- **Category Organization**: Group related articles
- **View Tracking**: Analytics on article popularity
- **Search Functionality**: Quick content discovery

---

## 🔌 API Integration

### Google Gemini AI Integration

**Configuration:**

The system uses the `openai-php/laravel` package configured for Google Gemini:

```php
// config/openai.php
'base_uri' => 'https://generativelanguage.googleapis.com/v1beta/models',
'api_key' => env('GEMINI_API_KEY'),
```

**API Endpoints Used:**

1. **Content Generation**
   ```
   POST /v1beta/models/gemini-flash-latest:generateContent
   ```

**Request Format:**

```json
{
  "contents": [
    {
      "parts": [
        {
          "text": "Your prompt here"
        }
      ]
    }
  ],
  "generationConfig": {
    "response_mime_type": "application/json"  // For structured responses
  }
}
```

**Response Format:**

```json
{
  "candidates": [
    {
      "content": {
        "parts": [
          {
            "text": "AI response here"
          }
        ],
        "role": "model"
      }
    }
  ]
}
```

---

## 📁 File Structure

```
smart-desk/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── KnowledgeBaseController.php    # KB CRUD
│   │   │   │   ├── SlaPolicyController.php        # SLA management
│   │   │   │   └── UserController.php             # User management
│   │   │   ├── Agent/
│   │   │   │   ├── DashboardController.php        # Agent dashboard
│   │   │   │   └── PerformanceController.php      # Performance metrics
│   │   │   ├── AiChatController.php               # AI chatbot
│   │   │   ├── AuthController.php                 # Authentication
│   │   │   ├── HelpCenterController.php           # Public KB
│   │   │   ├── LanguageController.php             # i18n
│   │   │   ├── ProfileController.php              # User profile
│   │   │   └── TicketController.php               # Ticket CRUD
│   │   └── Middleware/
│   │       └── RoleMiddleware.php                 # Role-based access
│   │
│   ├── Models/
│   │   ├── ChatMessage.php                        # AI chat messages
│   │   ├── KnowledgeBaseArticle.php               # KB articles
│   │   ├── Permission.php                         # Permissions
│   │   ├── Role.php                               # Roles
│   │   ├── SlaPolicy.php                          # SLA policies
│   │   ├── Ticket.php                             # Tickets
│   │   ├── TicketActivityLog.php                  # Activity tracking
│   │   ├── TicketAttachment.php                   # File uploads
│   │   ├── TicketMessage.php                      # Ticket messages
│   │   └── User.php                               # Users
│   │
│   └── Services/
│       └── AiService.php                          # AI integration service
│
├── database/
│   ├── migrations/                                # Database schema
│   ├── seeders/                                   # Data seeders
│   └── database.sqlite                            # SQLite database
│
├── resources/
│   ├── views/
│   │   ├── admin/                                 # Admin views
│   │   │   ├── kb/                                # Knowledge Base
│   │   │   ├── sla/                               # SLA policies
│   │   │   └── users/                             # User management
│   │   ├── agent/                                 # Agent views
│   │   │   ├── dashboard.blade.php
│   │   │   └── performance.blade.php
│   │   ├── ai-chat/                               # AI chatbot UI
│   │   │   └── index.blade.php
│   │   ├── auth/                                  # Authentication
│   │   │   ├── login.blade.php
│   │   │   ├── register.blade.php
│   │   │   └── forgot-password.blade.php
│   │   ├── components/                            # Reusable components
│   │   │   ├── app-layout.blade.php
│   │   │   ├── guest-layout.blade.php
│   │   │   └── navbar.blade.php
│   │   ├── help-center/                           # Knowledge base
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   ├── tickets/                               # Ticket views
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── show.blade.php
│   │   ├── dashboard.blade.php                    # Customer dashboard
│   │   └── welcome.blade.php                      # Landing page
│   │
│   ├── css/
│   │   └── app.css                                # Tailwind styles
│   └── js/
│       └── app.js                                 # Frontend scripts
│
├── routes/
│   ├── web.php                                    # Web routes
│   └── console.php                                # Artisan commands
│
├── public/
│   ├── images/                                    # Static images
│   │   └── ai_robot_3d.png                        # Hero image
│   └── index.php                                  # Entry point
│
├── tests/                                         # PHPUnit tests
│   ├── Feature/                                   # Feature tests
│   └── Unit/                                      # Unit tests
│
├── .env.example                                   # Environment template
├── composer.json                                  # PHP dependencies
├── package.json                                   # Node dependencies
├── vite.config.js                                 # Vite configuration
└── README.md                                      # This file
```

---

## 📖 Usage Guide

### For Customers

#### Creating a Ticket

1. **Login** to your account
2. **Navigate** to Dashboard
3. **Click** "Create Ticket" button
4. **Fill in** the form:
   - Title: Brief summary of the issue
   - Description: Detailed explanation
   - Priority: Low/Medium/High
   - Category: Select appropriate category
5. **Attach** files if needed (optional)
6. **Submit** the ticket

#### Using AI Chat

1. **Click** "Chat with AI" from the dashboard
2. **Type** your question or issue
3. **Startify AI** will respond instantly
4. To create a ticket via AI:
   - Simply tell the AI: "I want to create a ticket"
   - Provide details when prompted
   - AI will automatically create the ticket

#### Tracking Tickets

- View all your tickets on the **My Tickets** page
- Click any ticket to see details, messages, and status
- Add comments to communicate with support agents

### For Agents

#### Managing Tickets

1. **Access** the Agent Dashboard
2. **View** assigned tickets or queue
3. **Click** a ticket to open
4. **Actions available:**
   - Change status
   - Assign to another agent
   - Add internal notes (invisible to customer)
   - Generate AI reply
   - Attach files
   - Reply to customer

#### Using AI Reply Generator

1. **Open** a ticket
2. **Click** "AI Suggest Reply" button
3. **Review** the generated response
4. **Edit** as needed
5. **Send** to customer

#### Performance Dashboard

- View your KPIs:
  - Tickets resolved
  - Average response time
  - Average resolution time
  - SLA compliance rate

### For Admins

#### Managing Users

1. Navigate to **Admin → Users**
2. View all users in the system
3. Assign roles (Customer, Agent, Manager, Admin)
4. Manage permissions

#### Creating SLA Policies

1. Navigate to **Admin → SLA Policies**
2. Click "Create Policy"
3. Set:
   - Name
   - Description
   - Priority level
   - Response time (minutes)
   - Resolution time (minutes)
4. Activate the policy

#### Knowledge Base Management

1. Navigate to **Admin → Knowledge Base**
2. Create articles with:
   - Title
   - Category
   - Rich content (HTML)
   - SEO-friendly slug
3. Publish or save as draft

---

## 🧪 Testing

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Feature/TicketTest.php
```

### Test Structure

```
tests/
├── Feature/
│   ├── AuthTest.php              # Authentication tests
│   ├── TicketTest.php            # Ticket CRUD tests
│   ├── RolePermissionTest.php    # RBAC tests
│   └── AiChatTest.php            # AI chatbot tests
└── Unit/
    ├── TicketModelTest.php       # Ticket model tests
    └── AiServiceTest.php         # AI service tests
```

### Example Test

```php
public function test_customer_can_create_ticket()
{
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->post('/tickets', [
        'title' => 'Test Ticket',
        'description' => 'This is a test ticket',
        'priority' => 'medium',
        'category' => 'technical',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('tickets', [
        'title' => 'Test Ticket',
        'user_id' => $user->id,
    ]);
}
```

---

## 🎨 UI/UX Highlights

### Design System

- **Color Palette**:
  - Primary: Purple (`#8B5CF6`, `#A78BFA`)
  - Background: Dark (`#0a0a0f`, `#1a1425`)
  - Accent: Gradient overlays
  
- **Typography**:
  - Font Family: System fonts (Inter, Segoe UI)
  - Headings: Medium weight, tracking-tight
  - Body: Light weight, increased line-height

- **Effects**:
  - **Glassmorphism**: Frosted glass effect with backdrop-blur
  - **Animations**: Floating, spinning, hover transitions
  - **Shadows**: Layered drop-shadows for depth

### Responsive Design

- **Mobile-First**: Optimized for mobile devices
- **Breakpoints**:
  - sm: 640px
  - md: 768px
  - lg: 1024px
  - xl: 1280px
  - 2xl: 1536px

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up mail service (SMTP, SES, etc.)
- [ ] Add Gemini API key
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm run build`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set up queue worker: `php artisan queue:work --daemon`
- [ ] Configure cron for scheduled tasks
- [ ] Set proper file permissions
- [ ] Enable HTTPS/SSL

### Deployment Commands

```bash
# Optimize for production
php artisan optimize

# Clear all caches
php artisan optimize:clear

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. **Fork** the repository
2. **Create** a feature branch: `git checkout -b feature/amazing-feature`
3. **Commit** your changes: `git commit -m 'Add amazing feature'`
4. **Push** to the branch: `git push origin feature/amazing-feature`
5. **Open** a Pull Request

### Code Style

- Follow PSR-12 coding standards
- Use Laravel Pint for formatting: `./vendor/bin/pint`
- Write tests for new features
- Update documentation

---

## 🐛 Known Issues & Roadmap

### Current Limitations

- AI chatbot context limited to last 10 messages
- File upload size limited to 10MB
- No real-time notifications (coming soon)
- No mobile app (web-only)

### Upcoming Features

- [ ] Real-time notifications with Pusher/Laravel Echo
- [ ] Email notifications for ticket updates
- [ ] Advanced analytics dashboard
- [ ] API for third-party integrations
- [ ] Mobile app (React Native)
- [ ] Multi-tenancy support
- [ ] Advanced AI features (auto-categorization, priority detection)
- [ ] Integration with popular platforms (Slack, Teams, Discord)

---

## 📄 License

This project is licensed under the **MIT License**.

```
MIT License

Copyright (c) 2025 SmartDesk AI

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Support & Contact

<!-- - **GitHub Issues**: [Report a bug](https://github.com/yourusername/smart-desk/issues) -->
- **Email**: najmirza7867@gmail.com
<!-- - **Documentation**: [Wiki](https://github.com/yourusername/smart-desk/wiki) -->

---

## 🙏 Acknowledgments

- **Laravel Framework** - The PHP framework for web artisans
- **Google Gemini AI** - Powering our AI features
- **Tailwind CSS** - For beautiful, responsive UI
- **Livewire** - Making dynamic interfaces simple
- **Heroicons** - Beautiful hand-crafted SVG icons

---

## 📊 Project Statistics

- **Lines of Code**: ~15,000+
- **Files**: 100+
- **Database Tables**: 12
- **Routes**: 30+
- **Controllers**: 12
- **Models**: 10
- **Migrations**: 18
- **UI Components**: 20+

---

**Made with ❤️ by the SmartDesk Team**

⭐ **Star this repo** if you find it useful!
