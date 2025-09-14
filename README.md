# 🏗️ Muaqaisat System - Construction & Infrastructure Dashboard MVP

A modern web-based dashboard that integrates standardized Price Book data with live project information, enabling stakeholders to view projects, analyze costs, and generate actionable insights in real time.

## 🎯 Problem Solved

Stakeholders (ministries, contractors, consultants, auditors) lack a single modern interface to view ongoing projects, cost benchmarks, and progress data. Data is scattered across spreadsheets and documents → hard to compare, track, or make quick decisions.

## 💡 Solution

Build a modern web-based dashboard that integrates the standardized Price Book with live project data, so stakeholders can:

- **View Current Projects**: See active projects (location, budget, progress, contractor)
- **Analyze Reference Data**: Explore the national Price Book of construction items
- **Generate Insights & Reports**: Automatic KPIs, cost analysis, and risk identification

## 🚀 Features

### Phase 1 (MVP Dashboard) - ✅ COMPLETED

#### 📊 Main Dashboard
- Clean, modern interface with key performance indicators
- Total projects, active projects, budget overview, and variance tracking
- Project status distribution and category breakdown
- Recent projects overview with progress indicators

#### 📚 Price Book Explorer
- Search and filter construction items by name, code, or description
- Category-based filtering (Buildings, Roads, Water, Tanks, Parks, Power)
- Price range filtering for budget planning
- Detailed item information with cost breakdowns (materials, labor, equipment)
- Specifications and regional pricing data

#### 🗺️ Project Overview
- List and map view of all projects (map view placeholder for future enhancement)
- Advanced filtering by category, status, region, and search terms
- Detailed project cards with progress tracking
- Budget vs actual cost analysis with variance indicators
- Timeline information and contractor details

#### 📈 Analytics & Insights
- Highest budget projects identification
- Projects over budget alerts
- Most used price book items analysis
- Category-wise spending breakdown
- Risk indicators for budget, timeline, and resource management
- Export functionality for reports

#### 🔧 Admin Panel (Filament)
- Complete CRUD operations for all entities
- Dashboard widgets with key metrics
- Data management for categories, price book items, projects, and project items

## 🛠️ Technical Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Admin Panel**: Filament v4
- **Frontend**: Tailwind CSS 4.0
- **Database**: SQLite (for development)
- **Build Tool**: Vite

## 📊 Database Schema

### Core Entities

1. **Categories**: Project and price book item categorization
2. **PriceBookItems**: Standardized construction items with pricing
3. **Projects**: Construction projects with location, budget, and progress data
4. **ProjectItems**: Line items linking projects to price book items

### Key Features
- Comprehensive relationships between entities
- Automatic calculation of totals and variances
- Support for regional pricing multipliers
- JSON fields for specifications and attachments

## 🚀 Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and NPM

### Installation

1. **Clone and setup**
   ```bash
   git clone <repository-url>
   cd muaqaisat_system
   composer install
   npm install
   ```

2. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Start development server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   - **Main Dashboard**: http://localhost:8000
   - **Admin Panel**: http://localhost:8000/admin
     - Email: admin@muaqaisat.gov
     - Password: password (default)

## 📋 Sample Data

The system comes pre-populated with realistic sample data:

### Categories (6)
- Buildings (residential/commercial construction)
- Roads & Infrastructure (highways, bridges)
- Water Systems (supply, treatment, distribution)
- Storage Tanks (water storage facilities)
- Parks & Recreation (public spaces, playgrounds)
- Power & Electrical (solar, transformers, distribution)

### Price Book Items (15+)
- Comprehensive construction items across all categories
- Realistic pricing with cost breakdowns
- Detailed specifications and standards

### Projects (8)
- Diverse project types across all categories
- Various statuses (active, planning, completed, on hold)
- Realistic budgets and progress tracking
- Geographic distribution across Nigerian regions

## 🎯 MVP Success Metrics

- ✅ **Dashboard Interface**: Clean, modern UI with intuitive navigation
- ✅ **Price Book Coverage**: 100% coverage of baseline categories
- ✅ **Project Visibility**: All active projects logged and visible
- ✅ **KPI Generation**: 6+ KPIs automatically generated per category
- ✅ **Search & Filter**: Comprehensive filtering across all modules
- ✅ **Admin Management**: Complete CRUD operations via Filament

## 🔮 Phase 2 Enhancements (Future)

- **Regional Allowances**: Location-based price adjustments
- **Historical Trends**: Track price changes year over year
- **Role-based Access**: Different permissions for engineers, finance, contractors
- **API Integrations**: ERP and tendering systems connectivity
- **Interactive Maps**: Real project locations with clustering
- **Advanced Reporting**: PDF exports, scheduled reports
- **Mobile Optimization**: Responsive design for mobile devices

## 👥 Target Users

- **Government Ministries**: Transparency and oversight of budgets and projects
- **Contractors**: Easy access to reference rates and visibility into active tenders
- **Consultants**: Benchmark designs against national rates
- **Auditors**: One-click reports to validate costs and identify discrepancies

## 🏆 Value Proposition

- **Transparency**: All project data centralized and accessible
- **Efficiency**: Quick access to standardized pricing and project status
- **Insights**: Automatic identification of cost overruns and project risks
- **Standardization**: National price book ensures consistent pricing across projects
- **Accountability**: Clear tracking of budget variances and project progress

## 📞 Support

For technical support or feature requests, please contact the development team.

---

**Built with ❤️ for better infrastructure management**