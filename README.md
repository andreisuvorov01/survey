# Survey Plugin for Moodle

A comprehensive survey system plugin for Moodle that allows administrators to create and manage surveys, and users to participate in them.

## Features

### For Administrators
- Create and manage surveys with custom questions
- Set survey availability dates
- Multiple question types: single choice, multiple choice, and text
- View survey results and statistics
- Export survey data
- Event logging for survey activities

### For Users
- Participate in active surveys
- View survey completion status
- User-friendly interface with dynamic form validation
- Responsive design for mobile devices

### Technical Features
- Full Moodle 4.3+ compatibility
- Event-driven architecture
- Privacy API integration
- Modern JavaScript with AMD modules
- Bootstrap-based responsive design
- Comprehensive database structure

## Requirements

- Moodle 4.3+ (2023100900)
- PHP 7.4+
- JavaScript enabled in browser

## Installation

1. Copy the `survey` folder to `[moodle]/local/survey/`
2. Log in as administrator
3. Go to "Site administration" → "Notifications"
4. Follow the installation instructions

## Database Structure

### local_survey_surveys
Stores survey information including name, description, and availability dates.

### local_survey_questions
Contains survey questions with types (single, multiple, text) and options.

### local_survey_answers
Stores user responses to survey questions.

## Capabilities

- `local/survey:view` - View and participate in surveys (all authenticated users)
- `local/survey:manage` - Create, edit, and delete surveys (administrators)
- `local/survey:viewresults` - View survey results and statistics

## Usage

### Creating a Survey
1. Navigate to the survey management page
2. Click "Create new survey"
3. Enter survey details (name, description, dates)
4. Add questions with appropriate types
5. Save the survey

### Participating in a Survey
1. Go to the surveys page
2. Select an available survey
3. Answer all questions
4. Submit your responses

### Viewing Results
1. Go to survey management
2. Click on a survey
3. View response statistics and individual answers

## API Functions

### Core Functions
- `local_survey_get_survey($surveyid)` - Get survey by ID
- `local_survey_get_questions($surveyid)` - Get all questions for a survey
- `local_survey_save_answers($surveyid, $userid, $answers)` - Save user answers
- `local_survey_get_question_statistics($surveyid)` - Get survey statistics

### Event System
- `survey_created` - Triggered when a survey is created
- `survey_updated` - Triggered when a survey is updated
- `survey_deleted` - Triggered when a survey is deleted
- `survey_submitted` - Triggered when a user submits answers

## JavaScript Features

### Dynamic Form Handling
- Real-time form validation
- Dynamic question management
- Responsive UI updates

### Survey Interface
- Progress tracking
- Form state management
- Error handling

## File Structure

```
local/survey/
├── amd/src/                    # JavaScript modules
│   ├── dynamic_questions.js    # Question management
│   └── dynamic_survey.js       # Survey interface
├── classes/                    # PHP classes
│   ├── event/                  # Event classes
│   ├── form/                   # Form classes
│   └── privacy/                # Privacy API
├── db/                         # Database files
│   ├── access.php              # Capabilities
│   ├── install.xml             # Database schema
│   └── upgrade.php             # Upgrade scripts
├── lang/                       # Language files
│   ├── en/local_survey.php
│   └── ru/local_survey.php
├── admin/                      # Administration pages
├── index.php                   # Main survey page
├── edit.php                    # Survey editor
├── results.php                 # Results viewer
├── view.php                    # Survey view
├── lib.php                     # Library functions
├── styles.css                  # CSS styles
└── version.php                 # Plugin version
```

## Configuration

### Survey Settings
- Survey availability dates
- Question types and options
- Response collection settings

### Permissions
Configure through Moodle's role system:
- Default roles have appropriate capabilities
- Custom roles can be configured as needed

## Troubleshooting

### Common Issues
1. **Surveys not appearing**: Check survey dates and user permissions
2. **Questions not saving**: Verify database permissions and form validation
3. **Statistics not calculating**: Check cron job execution

### Logging
- All survey activities are logged in Moodle's event system
- Check "Reports" → "Logs" for detailed activity tracking

## Support

For technical support:
1. Check Moodle logs for errors
2. Verify database table structure
3. Ensure proper file permissions
4. Test with different user roles

## License

GNU GPL v3 or later

## Version History

- v1.0.9: Stable release with full survey functionality
- v1.0.0: Initial release with basic survey features

## Contributing

Contributions are welcome! Please ensure:
- Code follows Moodle coding standards
- All new features include tests
- Documentation is updated accordingly