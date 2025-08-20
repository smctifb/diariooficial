/*!
 * jQuery Validation Plugin v1.19.2
 *
 * https://jqueryvalidation.org/
 *
 * Copyright (c) 2020 Jörn Zaefferer
 * Released under the MIT license
 */
(function (factory) {
    if (typeof define === "function" && define.amd) {
        define(["jquery", "./jquery.validate"], factory);
    } else if (typeof module === "object" && module.exports) {
        module.exports = factory(require("jquery"));
    } else {
        factory(jQuery);
    }
}(function ($) {
    //var appBaseUrl = 'https://Sigarp.com.br';

    (function () {

        function stripHtml(value) {

            // Remove html tags and space chars
            return value.replace(/<.[^<>]*?>/g, " ").replace(/&nbsp;|&#160;/gi, " ")

                    // Remove punctuation
                    .replace(/[.(),;:!?%#$'\"_+=\/\-“”’]*/g, "");
        }

        $.validator.addMethod("maxWords", function (value, element, params) {
            return this.optional(element) || stripHtml(value).match(/\b\w+\b/g).length <= params;
        }, $.validator.format("Please enter {0} words or less."));

        $.validator.addMethod("minWords", function (value, element, params) {
            return this.optional(element) || stripHtml(value).match(/\b\w+\b/g).length >= params;
        }, $.validator.format("Please enter at least {0} words."));

        $.validator.addMethod("rangeWords", function (value, element, params) {
            var valueStripped = stripHtml(value),
                    regex = /\b\w+\b/g;
            return this.optional(element) || valueStripped.match(regex).length >= params[ 0 ] && valueStripped.match(regex).length <= params[ 1 ];
        }, $.validator.format("Please enter between {0} and {1} words."));

    }());

    /*
     * Brazillian CNH number (Carteira Nacional de Habilitacao) is the License Driver number.
     * CNH numbers have 11 digits in total: 9 numbers followed by 2 check numbers that are being used for validation.
     */
    $.validator.addMethod("cnhBR", function (value) {

        // Removing special characters from value
        value = value.replace(/([~!@#$%^&*()_+=`{}\[\]\-|\\:;'<>,.\/? ])+/g, "");

        // Checking value to have 11 digits only
        if (value.length !== 11) {
            return false;
        }

        var sum = 0, dsc = 0, firstChar,
                firstCN, secondCN, i, j, v;

        firstChar = value.charAt(0);

        if (new Array(12).join(firstChar) === value) {
            return false;
        }

        // Step 1 - using first Check Number:
        for (i = 0, j = 9, v = 0; i < 9; ++i, --j) {
            sum += +(value.charAt(i) * j);
        }

        firstCN = sum % 11;
        if (firstCN >= 10) {
            firstCN = 0;
            dsc = 2;
        }

        sum = 0;
        for (i = 0, j = 1, v = 0; i < 9; ++i, ++j) {
            sum += +(value.charAt(i) * j);
        }

        secondCN = sum % 11;
        if (secondCN >= 10) {
            secondCN = 0;
        } else {
            secondCN = secondCN - dsc;
        }

        return (String(firstCN).concat(secondCN) === value.substr(-2));

    }, "Númedo da CNH inválido");

    /*
     * Brazillian value number (Cadastrado de Pessoas Juridica).
     * value numbers have 14 digits in total: 12 numbers followed by 2 check numbers that are being used for validation.
     */
    $.validator.addMethod("cnpjBR", function (value, element) {
        "use strict";

        if (this.optional(element)) {
            return true;
        }

        // Removing no number
        value = value.replace(/[^\d]+/g, "");

        // Checking value to have 14 digits only
        if (value.length !== 14) {
            return false;
        }

        // Elimina values invalidos conhecidos
        if (value === "00000000000000" ||
                value === "11111111111111" ||
                value === "22222222222222" ||
                value === "33333333333333" ||
                value === "44444444444444" ||
                value === "55555555555555" ||
                value === "66666666666666" ||
                value === "77777777777777" ||
                value === "88888888888888" ||
                value === "99999999999999") {
            return false;
        }

        // Valida DVs
        var tamanho = (value.length - 2);
        var numeros = value.substring(0, tamanho);
        var digitos = value.substring(tamanho);
        var soma = 0;
        var pos = tamanho - 7;

        for (var i = tamanho; i >= 1; i--) {
            soma += numeros.charAt(tamanho - i) * pos--;
            if (pos < 2) {
                pos = 9;
            }
        }

        var resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

        if (resultado !== parseInt(digitos.charAt(0), 10)) {
            return false;
        }

        tamanho = tamanho + 1;
        numeros = value.substring(0, tamanho);
        soma = 0;
        pos = tamanho - 7;

        for (var il = tamanho; il >= 1; il--) {
            soma += numeros.charAt(tamanho - il) * pos--;
            if (pos < 2) {
                pos = 9;
            }
        }

        resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

        if (resultado !== parseInt(digitos.charAt(1), 10)) {
            return false;
        }

        return true;

    }, "CNPJ Inválido");

    /*
     * Brazillian CPF number (Cadastrado de Pessoas Físicas) is the equivalent of a Brazilian tax registration number.
     * CPF numbers have 11 digits in total: 9 numbers followed by 2 check numbers that are being used for validation.
     */
    $.validator.addMethod("cpfBR", function (value, element) {
        "use strict";

        if (this.optional(element)) {
            return true;
        }

        // Removing special characters from value
        value = value.replace(/([~!@#$%^&*()_+=`{}\[\]\-|\\:;'<>,.\/? ])+/g, "");

        // Checking value to have 11 digits only
        if (value.length !== 11) {
            return false;
        }

        var sum = 0,
                firstCN, secondCN, checkResult, i;

        firstCN = parseInt(value.substring(9, 10), 10);
        secondCN = parseInt(value.substring(10, 11), 10);

        checkResult = function (sum, cn) {
            var result = (sum * 10) % 11;
            if ((result === 10) || (result === 11)) {
                result = 0;
            }
            return (result === cn);
        };

        // Checking for dump data
        if (value === "" ||
                value === "00000000000" ||
                value === "11111111111" ||
                value === "22222222222" ||
                value === "33333333333" ||
                value === "44444444444" ||
                value === "55555555555" ||
                value === "66666666666" ||
                value === "77777777777" ||
                value === "88888888888" ||
                value === "99999999999"
                ) {
            return false;
        }

        // Step 1 - using first Check Number:
        for (i = 1; i <= 9; i++) {
            sum = sum + parseInt(value.substring(i - 1, i), 10) * (11 - i);
        }

        // If first Check Number (CN) is valid, move to Step 2 - using second Check Number:
        if (checkResult(sum, firstCN)) {
            sum = 0;
            for (i = 1; i <= 10; i++) {
                sum = sum + parseInt(value.substring(i - 1, i), 10) * (12 - i);
            }
            return checkResult(sum, secondCN);
        }
        return false;

    }, "CPF Inválido");

    // faixa de limite de percentual aceito para as ARPs
    $.validator.addMethod("rangeRatioARPs", function(value, element) {
        // Substitui vírgula por ponto para tratar valores como 50,55
        var formattedValue = value.replace(',', '.');
        var number = parseFloat(formattedValue);

        // Valida se é um número válido (não NaN), maior ou igual a 0 e menor ou igual a 100
        return this.optional(element) || (!isNaN(number) && number >= 0 && number <= 100);
    }, "Por favor, insira percentual válido, entre 0 e 100.");


// https://jqueryvalidation.org/creditcard-method/
// based on https://en.wikipedia.org/wiki/Luhn_algorithm
    $.validator.addMethod("creditcard", function (value, element) {
        if (this.optional(element)) {
            return "dependency-mismatch";
        }

        // Accept only spaces, digits and dashes
        if (/[^0-9 \-]+/.test(value)) {
            return false;
        }

        var nCheck = 0,
                nDigit = 0,
                bEven = false,
                n, cDigit;

        value = value.replace(/\D/g, "");

        // Basing min and max length on
        // https://dev.ean.com/general-info/valid-card-types/
        if (value.length < 13 || value.length > 19) {
            return false;
        }

        for (n = value.length - 1; n >= 0; n--) {
            cDigit = value.charAt(n);
            nDigit = parseInt(cDigit, 10);
            if (bEven) {
                if ((nDigit *= 2) > 9) {
                    nDigit -= 9;
                }
            }

            nCheck += nDigit;
            bEven = !bEven;
        }

        return (nCheck % 10) === 0;
    }, "Por favor digite um número de cartão de crédito válido.");

    $.validator.addMethod("ipv4", function (value, element) {
        return this.optional(element) || /^(25[0-5]|2[0-4]\d|[01]?\d\d?)\.(25[0-5]|2[0-4]\d|[01]?\d\d?)\.(25[0-5]|2[0-4]\d|[01]?\d\d?)\.(25[0-5]|2[0-4]\d|[01]?\d\d?)$/i.test(value);
    }, "Please enter a valid IP v4 address.");

    $.validator.addMethod("ipv6", function (value, element) {
        return this.optional(element) || /^((([0-9A-Fa-f]{1,4}:){7}[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){6}:[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){5}:([0-9A-Fa-f]{1,4}:)?[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){4}:([0-9A-Fa-f]{1,4}:){0,2}[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){3}:([0-9A-Fa-f]{1,4}:){0,3}[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){2}:([0-9A-Fa-f]{1,4}:){0,4}[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){6}((\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b)\.){3}(\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b))|(([0-9A-Fa-f]{1,4}:){0,5}:((\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b)\.){3}(\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b))|(::([0-9A-Fa-f]{1,4}:){0,5}((\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b)\.){3}(\b((25[0-5])|(1\d{2})|(2[0-4]\d)|(\d{1,2}))\b))|([0-9A-Fa-f]{1,4}::([0-9A-Fa-f]{1,4}:){0,5}[0-9A-Fa-f]{1,4})|(::([0-9A-Fa-f]{1,4}:){0,6}[0-9A-Fa-f]{1,4})|(([0-9A-Fa-f]{1,4}:){1,7}:))$/i.test(value);
    }, "Please enter a valid IP v6 address.");

    // Limit the number of files in a FileList.
    $.validator.addMethod("maxfiles", function (value, element, param) {
        if (this.optional(element)) {
            return true;
        }

        if ($(element).attr("type") === "file") {
            if (element.files && element.files.length > param) {
                return false;
            }
        }

        return true;
    }, $.validator.format("Selecione no máximo {0} arquivos."));

    // Limit the size of each individual file in a FileList.
    $.validator.addMethod("maxsize", function (value, element, param) {
        if (this.optional(element)) {
            return true;
        }

        if ($(element).attr("type") === "file") {
            if (element.files && element.files.length) {
                for (var i = 0; i < element.files.length; i++) {
                    if (element.files[ i ].size > param) {
                        return false;
                    }
                }
            }
        }

        return true;
    }, $.validator.format("O tamanho do arquivo não deve exceder {0} bytes cada."));

    //Limit the size of all files in a FileList.
    $.validator.addMethod("maxsizetotal", function (value, element, param) {
        if (this.optional(element)) {
            return true;
        }
        if ($(element).attr("type") === "file") {
            if (element.files && element.files.length) {
                var totalSize = 0;

                for (var i = 0; i < element.files.length; i++) {
                    totalSize += element.files[ i ].size;
                    if (totalSize > param) {
                        return false;
                    }
                }
            }
        }
        return true;
    }, $.validator.format("O tamanho total de todos os arquivos não deve exceder {0} bytes."));

    $.validator.addMethod("password", function (value, element) {
        return this.optional(element) || /^(?=.*\d)(?=.*[A-Z])(?=.*\W).*$/i.test(value);
    }, 'A senha deve conter ao menos uma letra maiúscula, um número e um caractere especial');

    $.validator.addMethod("notEqualTo", function (value, element, param) {
        return this.optional(element) || !$.validator.methods.equalTo.call(this, value, element, param);
    }, "Insira um valor diferente, os valores não devem ser iguais.");

    $.validator.addMethod("nowhitespace", function (value, element) {
        return this.optional(element) || /^\S+$/i.test(value);
    }, "Você não pode infomar espaços em branco");

    $.validator.addMethod("cepBR", function (cep_value, element) {
        return this.optional(element) || /^\d{2}.\d{3}-\d{3}?$|^\d{5}-?\d{3}?$/.test(cep_value);
    }, "Informe um CEP válido.");

    $.validator.addMethod("time", function (value, element) {
        return this.optional(element) || /^([01]\d|2[0-3]|[0-9])(:[0-5]\d){1,2}$/.test(value);
    }, "Insira um horário válido, entre 00:00 e 23:59");

    $.validator.addMethod("url2", function (value, element) {
        return this.optional(element) || /^(https?|ftp):\/\/(((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:)*@)?(((\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5]))|((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)*(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?)(:\d*)?)(\/((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)+(\/(([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)*)*)?)?(\?((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|[\uE000-\uF8FF]|\/|\?)*)?(#((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|\/|\?)*)?$/i.test(value);
    }, $.validator.messages.url);

    $.validator.addMethod("url", function(value, element) {
        return this.optional(element) || /^(https?:\/\/)[\da-z.-]+\.[a-z.]{2,6}(\/[\w .-]*)*\/?$/.test(value);
    }, "Insira uma URL válida e completa é necessário que ela possua http ou https.");

    $.validator.addMethod("date-time-input", function(value, element) {
        // Verifica se o valor está no formato correto
        if (!/^\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}$/.test(value)) {
            return false;
        }
    
        // Separa a data e hora
        const parts = value.split(' ');
        const datePart = parts[0].split('/');
        const timePart = parts[1].split(':');
    
        // Extrai dia, mês, ano, horas e minutos
        const day = parseInt(datePart[0], 10);
        const month = parseInt(datePart[1], 10) - 1; // Meses começam de 0
        const year = parseInt(datePart[2], 10);
        const hours = parseInt(timePart[0], 10);
        const minutes = parseInt(timePart[1], 10);
    
        // Verifica se a hora é válida
        if (hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
            return false;
        }
    
        // Cria um objeto de data e verifica se é válida
        const date = new Date(year, month, day);
        return date.getFullYear() === year && date.getMonth() === month && date.getDate() === day;
        
    }, "Insira uma data e hora válida no formato dd/mm/yyyy hh:mm.");


    $.validator.addMethod("uniqueCpfForEntidade", function (value, element) {
        $.validator.messages["uniqueCpfForEntidade"] = "O CPF informado já está em uso por um Paciente";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        var entidade = null;
        if ($("#entidade").length) {
            if ($("#entidade").val() != '' && $("#entidade").val() != null) {
                entidade = $("#entidade").val();
            } else {
                $.validator.messages["uniqueCpfForEntidade"] = "Selecione a Entidade para poder Prosseguir!";
                return false;
            }
        }

        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            data: {_action: "uniqueCpfForEntidade", cpf: value, id: $('#_id').val(), entidadeId: entidade},
            success: function (retorno) {
                if (retorno.status) {
                    if (retorno.unique == 'false' || retorno.unique == false) {
                        var id = retorno.id;
                        Swal.fire({
                            title: "O PACIENTE já esta cadastrdo!",
                            html: "Deseja ABRIR um ATENDIMENTO para ele!",
                            icon: "success",
                            showCancelButton: true,
                            confirmButtonText: "Sim, ABRIR!",
                            cancelButtonText: "Cancelar"
                        }).then(function (result) {
                            if (result.value) {
                                KTApp.blockPage({state: "danger"});
                                $.ajax({
                                    type: "POST",
                                    cache: false,
                                    url: url,
                                    dataType: "json",
                                    async: false,
                                    data: {_action: "setRedirectAtendimento", id: id},
                                    success: function (retorno) {
                                        if (retorno.status) {
                                            $(location).attr('href', 'https://Sigarp.com.br/admin/Atendimento/Form');
                                        }
                                    }
                                });
                            }
                        });
                    }
                    status = retorno.unique;
                } else {
                    $.validator.messages["uniqueCpfForEntidade"] = "Erro ao validar o CPF!";
                }
            },
            error: function () {
                $.validator.messages["uniqueCpfForEntidade"] = "Erro ao validar o CPF!";
            }
        });
        return status;
    }, '');

    $.validator.addMethod("uniqueCpfCnpj", function (value, element) {
        $.validator.messages["uniqueCpfCnpj"] = "O documento informado já está em uso no sistema.";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {_action: "uniqueCpfCnpj", doc: value, id: $('#_id').val()},
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } else {
                    $.validator.messages["uniqueCpfCnpj"] = "Erro ao validar o documento!";
                }
            },
            error: function () {
                $.validator.messages["uniqueCpfCnpj"] = "Erro ao validar o documento!";
            }
        });
        return status;
    }, '');

    $.validator.addMethod("uniqueCNPJ", function (value, element) {
        $.validator.messages["uniqueCNPJ"] = "O documento informado já está em uso no sistema.";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {_action: "uniqueCNPJ", cnpj: value, id: $('#_id').val(), lc: $('#_lc').val()},
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } else {
                    $.validator.messages["uniqueCNPJ"] = "O número do CNPJ é inválido.";
                }
            },
            error: function () {
                $.validator.messages["uniqueCNPJ"] = "Erro ao validar o documento!";
            }
        });
        return status;
    }, '');

    $.validator.addMethod("checkOpenRequest", function (value, element) {
        $.validator.messages["checkOpenRequest"] = "Já existe uma solicitação em aberto para esta Ata e Órgão Publico.";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {_action: "checkOpenRequest", publicAgencyId: $('#publicAgency').val(), priceAgreementId: value, id: $('#_id').val()},
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } else {
                    $.validator.messages["checkOpenRequest"] = "Já existe uma solicitação em aberto para esta Ata e Órgão Publico.";
                }
            },
            error: function () {
                $.validator.messages["checkOpenRequest"] = "Erro ao validar o vinculo já existente!";
            }
        });
        return status;
    }, '');

    $.validator.addMethod("fileDocumentType", function (value, element) {
        if (element.files.length > 0) {
            var extension = value.split('.').pop().toLowerCase();
            var validExtensions = ['pdf', 'doc', 'docx', 'xls', 'odt', 'ods', 'odp'];
            return $.inArray(extension, validExtensions) !== -1;
        }
        return true; 
    }, "Tipo de arquivo inválido. Por favor, selecione um arquivo com uma extensão válida (pdf, doc, docx, xls, odt, ods, odp).");


    $.validator.addMethod("uniqueUserEmail", function (value, element) {

        $.validator.messages["uniqueUserEmail"] = "O E-mail informado já está em uso no sistema";
        var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

        
        if (!emailPattern.test(value)) {
            $.validator.messages["uniqueUserEmail"] = "Formato de E-mail inválido!";
            return false;
        }

        $.validator.messages["uniqueUserEmail"] = "O E-mail informado já está em uso no sistema";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {_action: "uniqueUserEmail", email: value, id: $('#_id').val()},
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } else {
                    $.validator.messages["uniqueEmailForUser"] = "Erro ao validar o E-mail!";
                }
            },
            error: function () {
                $.validator.messages["uniqueEmailForUser"] = "Erro ao validar o E-mail!";
            }
        });
        return status;

    }, '');

    $.validator.addMethod("uniqueSupplierAndItemPerARP", function (value, element) {
        $.validator.messages["uniqueSupplierAndItemPerARP"] = "Já existe um item deste fornecedor cadastrado para esta ARP!";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {
                _action: "uniqueSupplierAndItemPerARP", 
                _id: $('#_id').val(),
                supplierId: value, 
                priceAgreementId: $('#priceAgreement').val(), 
                itemId: $('#item').val()
            },
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } 
            },
            error: function () {
                $.validator.messages["uniqueSupplierAndItemPerARP"] = "Não foi possível validar a relação entre o fornecedor e o itens !";
            }
        });

        
        return status;
    }, '');

    $.validator.addMethod("uniqueLinkPublicAgencyAndConsortium", function (value, element) {
        $.validator.messages["uniqueLinkPublicAgencyAndConsortium"] = "Já existe um vinculo entre este Órgão publico e Consócio!";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {
                _action: "uniqueLinkPublicAgencyAndConsortium", 
                _id: $('#_id').val(),
                publicAgencyId: value, 
                consortiumId: $('#consortium').val()
            },
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } 
            },
            error: function () {
                $.validator.messages["uniqueLinkPublicAgencyAndConsortium"] = "Não foi possível validar a relação entre o Órgão publico e Consócio !";
            }
        });

        
        return status;
    }, '');


    $.validator.addMethod("uniqueEstablishmentKitRelation", function (value, element) {
        $.validator.messages["uniqueEstablishmentKitRelation"] = "já existe um vinculo entre este kit e o estabelecimento!";
        var status = false;
        var url = appBaseUrl+'/ajax/additionalValidationMethod';
        
        $.ajax({
            type: "POST",
            cache: false,
            url: url,
            dataType: "json",
            async: false,
            type: "POST",
            data: {_action: "uniqueEstablishmentKitRelation", kitId: $('#kit').val(), establishmentId:value },
            success: function (retorno) {
                if (retorno.status) {
                    status = retorno.unique;
                } else {
                    $.validator.messages["uniqueEstablishmentKitRelation"] = "Erro ao validar a existência de relação entre o kit e o estabelecimento!";
                }
            },
            error: function () {
                $.validator.messages["uniqueEstablishmentKitRelation"] = "Erro ao validar a existência de relação entre o kit e o estabelecimento!";
            }
        });

        
        return status;
    }, '');

    return $;
}));

jQuery.fn.exists = function () {
    return ($(this).length > 0);
}