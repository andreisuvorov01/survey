<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Russian language strings for local_survey plugin.
 *
 * @package    local_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Опросы';
$string['pluginname_help'] = 'Этот плагин позволяет создавать и проходить опросы с различными типами вопросов.';

// General strings.
$string['survey'] = 'Опрос';
$string['surveys'] = 'Опросы';
$string['surveylist'] = 'Доступные опросы';
$string['addsurvey'] = 'Добавить опрос';
$string['editsurvey'] = 'Редактировать опрос';
$string['deletesurvey'] = 'Удалить опрос';
$string['createsurvey'] = 'Создать новый опрос';
$string['managesurveys'] = 'Управление опросами';

// Survey form fields.
$string['surveyname'] = 'Название опроса';
$string['surveyname_help'] = 'Введите название опроса.';
$string['surveyintro'] = 'Описание';
$string['surveyintro_help'] = 'Введите описание или введение к опросу.';
$string['timestart'] = 'Дата начала';
$string['timestart_help'] = 'Дата, когда опрос станет доступным. Оставьте пустым для немедленной доступности.';
$string['timeend'] = 'Дата окончания';
$string['timeend_help'] = 'Дата, когда опрос закроется. Оставьте пустым, если опрос бессрочный.';
$string['course'] = 'Курс';
$string['course_help'] = 'Выберите курс, к которому относится этот опрос.';

// Question types.
$string['question'] = 'Вопрос';
$string['questions'] = 'Вопросы';
$string['addquestion'] = 'Добавить вопрос';
$string['deletequestion'] = 'Удалить вопрос';
$string['questiontext'] = 'Текст вопроса';
$string['questiontext_help'] = 'Введите текст вопроса.';
$string['questiontype'] = 'Тип вопроса';
$string['questiontype_help'] = 'Выберите тип ответа для этого вопроса.';
$string['questiontype_single'] = 'Один вариант ответа';
$string['questiontype_multiple'] = 'Несколько вариантов ответа';
$string['questiontype_text'] = 'Текстовый ответ';
$string['questionoptions'] = 'Варианты ответов';
$string['questionoptions_help'] = 'Введите возможные варианты ответов для этого вопроса.';
$string['addoption'] = 'Добавить вариант';
$string['deleteoption'] = 'Удалить вариант';
$string['option'] = 'Вариант';
$string['questiontextplaceholder'] = 'Введите текст вопроса';
$string['optionplaceholder'] = 'Введите вариант ответа';

// Status strings.
$string['status_completed'] = 'Пройден';
$string['status_available'] = 'Доступен';
$string['status_notstarted'] = 'Ещё не начался';
$string['status_expired'] = 'Завершён';
$string['takesurvey'] = 'Пройти опрос';
$string['viewresults'] = 'Просмотреть результаты';
$string['viewanswers'] = 'Просмотреть ответы';
$string['responses'] = 'Ответы';
$string['responsecount'] = '{$a} ответов';
$string['noresponses'] = 'Ответов пока нет';
$string['available'] = 'Доступен сейчас';
$string['back'] = 'Назад';

// Actions.
$string['submit'] = 'Отправить';
$string['savechanges'] = 'Сохранить изменения';
$string['cancel'] = 'Отмена';
$string['confirmdelete'] = 'Вы уверены, что хотите удалить этот опрос? Все вопросы и ответы будут безвозвратно удалены.';
$string['confirmdeletequestion'] = 'Вы уверены, что хотите удалить этот вопрос?';
$string['deletesuccess'] = 'Опрос успешно удалён.';
$string['savesuccess'] = 'Опрос успешно сохранён.';
$string['submitsuccess'] = 'Ваши ответы успешно отправлены.';
$string['alreadycompleted'] = 'Вы уже прошли этот опрос.';
$string['submit_survey'] = 'Отправить опрос';
$string['multiple_select_hint'] = 'Вы можете выбрать несколько вариантов';
$string['text_answer_placeholder'] = 'Введите ваш ответ здесь...';

// Messages.
$string['nosurveys'] = 'На данный момент нет доступных опросов.';
$string['noquestions'] = 'В этом опросе нет вопросов.';
$string['alreadycompleted'] = 'Вы уже прошли этот опрос.';
$string['surveynotavailable'] = 'Этот опрос сейчас недоступен.';
$string['surveynotfound'] = 'Опрос не найден.';
$string['accessdenied'] = 'У вас нет прав для доступа к этой странице.';
$string['mustselectcourse'] = 'Пожалуйста, выберите курс для опроса.';
$string['atleastonequestion'] = 'Вы должны добавить хотя бы один вопрос к опросу.';
$string['atleastoneoption'] = 'Вопросы с выбором должны иметь хотя бы один вариант ответа.';
$string['error:endbeforestart'] = 'Дата окончания должна быть позже даты начала.';

// Table headers.
$string['surveynameheader'] = 'Название опроса';
$string['courseheader'] = 'Курс';
$string['startdateheader'] = 'Дата начала';
$string['enddateheader'] = 'Дата окончания';
$string['statusheader'] = 'Статус';
$string['responsesheader'] = 'Ответы';
$string['actionsheader'] = 'Действия';
$string['questionheader'] = 'Вопрос';
$string['typeheader'] = 'Тип';
$string['optionheader'] = 'Вариант';
$string['countheader'] = 'Количество';
$string['percentageheader'] = 'Процент';
$string['answerheader'] = 'Ответ';

// Results page.
$string['surveyresults'] = 'Результаты опроса';
$string['totalrespondents'] = 'Всего респондентов: {$a}';
$string['textanswers'] = 'Текстовые ответы';
$string['noanswers'] = 'Ответов пока нет.';

// Admin page.
$string['adminpagetitle'] = 'Администрирование опросов';
$string['allsurveys'] = 'Все опросы';

// Capabilities.
$string['survey:view'] = 'Просматривать опросы';
$string['survey:submit'] = 'Отправлять ответы на опросы';
$string['survey:manage'] = 'Создавать и управлять опросами';
$string['survey:viewreports'] = 'Просматривать результаты и отчёты опросов';

// Event strings.
$string['eventsurveycreated'] = 'Опрос создан';
$string['eventsurveyupdated'] = 'Опрос обновлён';
$string['eventsurveydeleted'] = 'Опрос удалён';
$string['eventsurveysubmitted'] = 'Опрос пройден';

// Privacy API.
$string['privacy:metadata:survey_answers'] = 'Хранит ответы пользователей на вопросы опросов.';
$string['privacy:metadata:survey_answers:userid'] = 'ID пользователя, отправившего ответ.';
$string['privacy:metadata:survey_answers:answer'] = 'Текст ответа или выбранный вариант(ы).';
$string['privacy:metadata:survey_answers:timecreated'] = 'Время отправки ответа.';
