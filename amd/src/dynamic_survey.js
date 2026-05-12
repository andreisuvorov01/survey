// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Dynamic survey form JavaScript module.
 *
 * @module     local_survey/dynamic_survey
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define([], function() {
    
    var questionCounter = 0;
    var optionCounters = {};
    var undoTimeout = null;
    
    var addAnimations = function() {
        var style = document.createElement('style');
        style.textContent = '@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}' +
                           '@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(100%);opacity:0}}';
        document.head.appendChild(style);
    };
    
    var showUndo = function(msg, onUndo) {
        var old = document.getElementById('undo-notif');
        if (old) {
            old.remove();
        }
        if (undoTimeout) {
            clearTimeout(undoTimeout);
        }
        
        var div = document.createElement('div');
        div.id = 'undo-notif';
        div.style.cssText = 'position:fixed;top:20px;right:20px;background:linear-gradient(135deg,#1a365d,#2c5282);' +
                           'color:white;padding:1rem 1.5rem;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.15);' +
                           'z-index:10000;display:flex;gap:1rem;animation:slideIn 0.3s';
        
        var span = document.createElement('span');
        span.textContent = msg;
        span.style.fontWeight = '500';
        
        var btn = document.createElement('button');
        btn.textContent = 'Отменить';
        btn.style.cssText = 'background:white;color:#1a365d;border:none;padding:0.5rem 1rem;' +
                           'border-radius:6px;font-weight:600;cursor:pointer';
        btn.onclick = function() {
            onUndo();
            div.remove();
            if (undoTimeout) {
                clearTimeout(undoTimeout);
            }
        };
        
        div.appendChild(span);
        div.appendChild(btn);
        document.body.appendChild(div);
        
        undoTimeout = setTimeout(function() {
            div.style.animation = 'slideOut 0.3s';
            setTimeout(function() {
                div.remove();
            }, 300);
        }, 5000);
    };
    
    var escapeHtml = function(text) {
        if (!text) {
            return '';
        }
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    };
    
    var buildOptionHtml = function(qIdx, oIdx, val) {
        return '<div class="option-item mb-2" style="display:flex;gap:0.5rem;align-items:center">' +
            '<input type="text" name="question_' + qIdx + '_option_' + oIdx + '_value" ' +
            'class="form-control option-input" placeholder="Введите текст варианта" value="' + escapeHtml(val) + '">' +
            '<button type="button" class="delete-option-btn" ' +
            'style="background:linear-gradient(135deg,#dc2626,#b91c1c);border:none;color:white;font-weight:700;' +
            'width:32px;height:32px;padding:0;border-radius:6px;cursor:pointer;font-size:1.2rem">&times;</button>' +
            '</div>';
    };
    
    var addQuestion = function(type, name, opts) {
        var container = document.getElementById('questions-container');
        if (!container) {
            return;
        }
        
        var idx = questionCounter;
        optionCounters[idx] = 0;
        
        var optsHtml = '<div class="options-container" data-question-index="' + idx + '"' +
                      (type === 'text' ? ' style="display:none"' : '') + '>';
        
        if (type !== 'text') {
            if (opts && opts.length > 0) {
                for (var i = 0; i < opts.length; i++) {
                    optsHtml += buildOptionHtml(idx, i, opts[i]);
                    optionCounters[idx]++;
                }
            } else {
                optsHtml += buildOptionHtml(idx, 0, '');
                optionCounters[idx] = 1;
            }
        }
        optsHtml += '</div>';
        
        var html = '<div class="question-item card mb-3 p-3" data-question-index="' + idx + '" ' +
            'style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:4px">' +
            '<div class="mb-2"><label>Текст вопроса</label>' +
            '<input type="text" name="question_' + idx + '_name" class="form-control" value="' + escapeHtml(name) + '"></div>' +
            '<div class="mb-2"><label>Тип вопроса</label>' +
            '<select name="question_' + idx + '_type" class="form-control question-type-select">' +
            '<option value="single"' + (type === 'single' ? ' selected' : '') + '>Один вариант</option>' +
            '<option value="multiple"' + (type === 'multiple' ? ' selected' : '') + '>Несколько вариантов</option>' +
            '<option value="text"' + (type === 'text' ? ' selected' : '') + '>Текстовый ответ</option>' +
            '</select></div>' +
            optsHtml +
            '<div style="display:flex;justify-content:space-between;margin-top:1rem">' +
            '<button type="button" class="add-option-btn" data-question-index="' + idx + '"' +
            (type === 'text' ? ' style="display:none"' : '') +
            ' style="padding:0.4rem 1rem;border:1px solid #6c757d;background:white;border-radius:4px;cursor:pointer">' +
            '+ Добавить вариант</button>' +
            '<button type="button" class="delete-question-btn" ' +
            'style="background:linear-gradient(135deg,#dc2626,#b91c1c);border:none;color:white;font-weight:600;' +
            'padding:0.5rem 1rem;border-radius:6px;cursor:pointer">🗑 Удалить вопрос</button>' +
            '</div></div>';
        
        container.insertAdjacentHTML('beforeend', html);
        questionCounter++;
    };
    
    var addOption = function(qIdx, val) {
        var container = document.querySelector('.question-item[data-question-index="' + qIdx + '"] .options-container');
        if (!container) {
            return;
        }
        
        var oIdx = optionCounters[qIdx] || 0;
        container.insertAdjacentHTML('beforeend', buildOptionHtml(qIdx, oIdx, val));
        optionCounters[qIdx] = oIdx + 1;
    };
    
    var reindex = function() {
        var questions = document.querySelectorAll('#questions-container .question-item');
        questionCounter = 0;
        optionCounters = {};
        
        questions.forEach(function(el) {
            el.setAttribute('data-question-index', questionCounter);
            
            el.querySelectorAll('input, select').forEach(function(inp) {
                var name = inp.getAttribute('name');
                var id = inp.getAttribute('id');
                if (name) {
                    inp.setAttribute('name', name.replace(/question_\d+_/, 'question_' + questionCounter + '_'));
                }
                if (id) {
                    inp.setAttribute('id', id.replace(/question_\d+_/, 'question_' + questionCounter + '_'));
                }
            });
            
            var addBtn = el.querySelector('.add-option-btn');
            if (addBtn) {
                addBtn.setAttribute('data-question-index', questionCounter);
            }
            
            var optCont = el.querySelector('.options-container');
            if (optCont) {
                optCont.setAttribute('data-question-index', questionCounter);
            }
            
            optionCounters[questionCounter] = el.querySelectorAll('.option-input').length;
            questionCounter++;
        });
    };
    
    return {
        init: function() {
            addAnimations();
            
            var existing = document.querySelectorAll('#questions-container .question-item');
            questionCounter = existing.length;
            
            existing.forEach(function(el) {
                var idx = parseInt(el.getAttribute('data-question-index'));
                optionCounters[idx] = el.querySelectorAll('.option-input').length;
            });
            
            var addQBtn = document.getElementById('add-question-btn');
            if (addQBtn) {
                addQBtn.onclick = function(e) {
                    e.preventDefault();
                    addQuestion('single', '', []);
                };
            }
            
            document.body.addEventListener('click', function(e) {
                var t = e.target;
                
                // Delete question
                if (t.classList.contains('delete-question-btn') || t.closest('.delete-question-btn')) {
                    e.preventDefault();
                    e.stopPropagation();
                    var btn = t.classList.contains('delete-question-btn') ? t : t.closest('.delete-question-btn');
                    var item = btn.closest('.question-item');
                    if (item) {
                        var clone = item.cloneNode(true);
                        var parent = item.parentNode;
                        var next = item.nextSibling;
                        item.remove();
                        reindex();
                        showUndo('Вопрос удалён', function() {
                            if (next) {
                                parent.insertBefore(clone, next);
                            } else {
                                parent.appendChild(clone);
                            }
                            reindex();
                        });
                    }
                    return;
                }
                
                // Add option
                if (t.classList.contains('add-option-btn')) {
                    e.preventDefault();
                    e.stopPropagation();
                    var qIdx = parseInt(t.getAttribute('data-question-index'));
                    addOption(qIdx, '');
                    return;
                }
                
                // Delete option
                if (t.classList.contains('delete-option-btn')) {
                    e.preventDefault();
                    e.stopPropagation();
                    var item = t.closest('.option-item');
                    if (item) {
                        var clone = item.cloneNode(true);
                        var parent = item.parentNode;
                        var next = item.nextSibling;
                        item.remove();
                        showUndo('Вариант удалён', function() {
                            if (next) {
                                parent.insertBefore(clone, next);
                            } else {
                                parent.appendChild(clone);
                            }
                        });
                    }
                    return;
                }
            });
            
            document.body.onchange = function(e) {
                if (e.target.classList.contains('question-type-select')) {
                    var type = e.target.value;
                    var item = e.target.closest('.question-item');
                    var optCont = item.querySelector('.options-container');
                    var addBtn = item.querySelector('.add-option-btn');
                    
                    if (type === 'text') {
                        optCont.style.display = 'none';
                        addBtn.style.display = 'none';
                    } else {
                        optCont.style.display = '';
                        addBtn.style.display = '';
                        if (optCont.querySelectorAll('.option-input').length === 0) {
                            var qIdx = parseInt(item.getAttribute('data-question-index'));
                            addOption(qIdx, '');
                        }
                    }
                }
            };
        }
    };
});
