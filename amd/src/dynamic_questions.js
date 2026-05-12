/**
 * AMD module for dynamic question management in survey form.
 *
 * @module     local_survey/dynamic_questions
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define(['jquery', 'core/str'], function($, str) {
    'use strict';

    /**
     * Question counter for unique IDs.
     * @type {number}
     */
    var questionCounter = 0;

    /**
     * Option counters for each question.
     * @type {Object}
     */
    var optionCounters = {};

    /**
     * Get strings for localization.
     * @returns {Promise}
     */
    function getStrings() {
        return str.get_strings([
            {'key': 'question', component: 'local_survey'},
            {'key': 'questiontext', component: 'local_survey'},
            {'key': 'questiontype', component: 'local_survey'},
            {'key': 'questiontype_single', component: 'local_survey'},
            {'key': 'questiontype_multiple', component: 'local_survey'},
            {'key': 'questiontype_text', component: 'local_survey'},
            {'key': 'deletequestion', component: 'local_survey'},
            {'key': 'addoption', component: 'local_survey'},
            {'key': 'option', component: 'local_survey'},
            {'key': 'deleteoption', component: 'local_survey'}
        ]);
    }

    /**
     * Create a new question block.
     * @param {number} index The question index.
     * @param {Object} strings Localized strings.
     * @returns {jQuery} The question element.
     */
    function createQuestionBlock(index, strings) {
        var questionHtml = '<div class="question-item border p-3 mb-3 rounded" data-question-index="' + index + '">' +
            '<div class="question-header d-flex justify-content-between align-items-center mb-2">' +
            '<h5 class="question-number mb-0">' + strings[0] + ' ' + (index + 1) + '</h5>' +
            '<button type="button" class="btn btn-danger btn-sm delete-question-btn" data-question-index="' + index + '">' +
            strings[6] + '</button>' +
            '</div>' +
            '<div class="form-group">' +
            '<label for="question_' + index + '_name">' + strings[1] + '</label>' +
            '<input type="text" name="question_' + index + '_name" id="question_' + index + '_name" ' +
            'class="form-control question-text-input" size="64">' +
            '</div>' +
            '<div class="form-group">' +
            '<label for="question_' + index + '_type">' + strings[2] + '</label>' +
            '<select name="question_' + index + '_type" id="question_' + index + '_type" ' +
            'class="form-control question-type-select">' +
            '<option value="single">' + strings[3] + '</option>' +
            '<option value="multiple">' + strings[4] + '</option>' +
            '<option value="text">' + strings[5] + '</option>' +
            '</select>' +
            '</div>' +
            '<div class="options-container" data-question-index="' + index + '">' +
            '</div>' +
            '<button type="button" class="btn btn-sm btn-secondary add-option-btn" data-question-index="' + index + '">' +
            strings[7] + '</button>' +
            '</div>';

        return $(questionHtml);
    }

    /**
     * Create a new option field.
     * @param {number} questionIndex The question index.
     * @param {number} optionIndex The option index.
     * @param {string} placeholder Placeholder text.
     * @returns {jQuery} The option element.
     */
    function createOptionField(questionIndex, optionIndex, placeholder) {
        var optionHtml = '<div class="option-item d-flex align-items-center mb-2">' +
            '<input type="text" name="question_' + questionIndex + '_option_' + optionIndex + '_value" ' +
            'class="form-control option-input mr-2" size="50" placeholder="' + placeholder + '">' +
            '<button type="button" class="btn btn-sm btn-danger delete-option-btn">×</button>' +
            '</div>';

        return $(optionHtml);
    }

    /**
     * Add a new question.
     * @param {jQuery} container The questions container.
     * @param {Object} strings Localized strings.
     */
    function addQuestion(container, strings) {
        var questionBlock = createQuestionBlock(questionCounter, strings);
        container.append(questionBlock);
        
        // Initialize option counter for this question.
        optionCounters[questionCounter] = 0;
        
        // Add one default option for choice questions.
        addOption(questionBlock.find('.options-container'), questionCounter, strings);
        
        questionCounter++;
        updateQuestionCount();
    }

    /**
     * Add a new option to a question.
     * @param {jQuery} optionsContainer The options container.
     * @param {number} questionIndex The question index.
     * @param {Object} strings Localized strings.
     */
    function addOption(optionsContainer, questionIndex, strings) {
        if (typeof optionCounters[questionIndex] === 'undefined') {
            optionCounters[questionIndex] = 0;
        }
        
        var optionField = createOptionField(questionIndex, optionCounters[questionIndex], strings[8]);
        optionsContainer.append(optionField);
        optionCounters[questionIndex]++;
    }

    /**
     * Update the question count hidden field.
     */
    function updateQuestionCount() {
        $('input[name="questioncount"]').val(questionCounter);
    }

    /**
     * Reindex questions after deletion.
     */
    function reindexQuestions() {
        var questions = $('.question-item');
        questions.each(function(index) {
            $(this).attr('data-question-index', index);
            $(this).find('.question-number').text('Question ' + (index + 1));
            
            // Update input names.
            $(this).find('input, select').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    var newName = name.replace(/question_\d+_/, 'question_' + index + '_');
                    $(this).attr('name', newName);
                }
                var id = $(this).attr('id');
                if (id) {
                    var newId = id.replace(/question_\d+_/, 'question_' + index + '_');
                    $(this).attr('id', newId);
                }
            });
            
            // Update button data attributes.
            $(this).find('.delete-question-btn').attr('data-question-index', index);
            $(this).find('.add-option-btn').attr('data-question-index', index);
            $(this).find('.options-container').attr('data-question-index', index);
        });
        
        questionCounter = questions.length;
        updateQuestionCount();
    }

    /**
     * Handle question type change.
     * @param {jQuery} select The type select element.
     * @param {Object} strings Localized strings.
     */
    function handleTypeChange(select, strings) {
        var questionItem = select.closest('.question-item');
        var optionsContainer = questionItem.find('.options-container');
        var addOptionBtn = questionItem.find('.add-option-btn');
        var type = select.val();
        
        if (type === 'text') {
            // Hide options for text questions.
            optionsContainer.hide();
            addOptionBtn.hide();
        } else {
            // Show options for choice questions.
            optionsContainer.show();
            addOptionBtn.show();
            
            // Add at least one option if none exist.
            if (optionsContainer.find('.option-item').length === 0) {
                var questionIndex = questionItem.data('question-index');
                addOption(optionsContainer, questionIndex, strings);
            }
        }
    }

    /**
     * Initialize the module.
     */
    function init() {
        console.log('Initializing dynamic questions...');
        
        getStrings().done(function(strings) {
            var container = $('#questions-container');
            
            if (container.length === 0) {
                console.error('Questions container not found!');
                return;
            }
            
            console.log('Container found, checking for existing questions...');
            
            // Count existing questions.
            var existingQuestions = container.find('.question-item');
            questionCounter = existingQuestions.length;
            console.log('Existing questions:', questionCounter);
            
            // Initialize option counters for existing questions.
            container.find('.question-item').each(function() {
                var qIndex = $(this).data('question-index');
                var optCount = $(this).find('.option-item').length;
                optionCounters[qIndex] = optCount;
                
                // Handle initial type state.
                var typeSelect = $(this).find('.question-type-select');
                if (typeSelect.length > 0) {
                    handleTypeChange(typeSelect, strings);
                }
            });
            
            // If no questions, add one by default.
            if (questionCounter === 0) {
                console.log('No questions, adding initial question...');
                addQuestion(container, strings);
            }
            
            // Add question button handler.
            $('#add-question-btn').on('click', function(e) {
                e.preventDefault();
                console.log('Add question clicked');
                addQuestion(container, strings);
            });
            
            // Delete question button handler (delegated).
            $(document).on('click', '.delete-question-btn', function(e) {
                e.preventDefault();
                $(this).closest('.question-item').remove();
                reindexQuestions();
            });
            
            // Add option button handler (delegated).
            $(document).on('click', '.add-option-btn', function(e) {
                e.preventDefault();
                var questionIndex = $(this).data('question-index');
                var optionsContainer = $(this).closest('.question-item').find('.options-container');
                addOption(optionsContainer, questionIndex, strings);
            });
            
            // Delete option button handler (delegated).
            $(document).on('click', '.delete-option-btn', function(e) {
                e.preventDefault();
                $(this).closest('.option-item').remove();
            });
            
            // Question type change handler (delegated).
            $(document).on('change', '.question-type-select', function() {
                handleTypeChange($(this), strings);
            });
            
            updateQuestionCount();
            console.log('Dynamic questions initialized successfully');
        }).fail(function() {
            console.error('Failed to load strings for dynamic questions');
        });
    }

    return {
        init: init
    };
});
