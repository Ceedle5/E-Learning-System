function ajax(a,t,c){$.ajax({type:"POST",url:a,dataType:"JSON",data:t,success:function(a){c(a)}})}	

function encryptData(data,key){const iv=CryptoJS.lib.WordArray.random(16);const encrypted=CryptoJS.AES.encrypt(data,CryptoJS.enc.Utf8.parse(key),{iv:iv,mode:CryptoJS.mode.CBC,padding:CryptoJS.pad.Pkcs7});return iv.concat(encrypted.ciphertext).toString(CryptoJS.enc.Base64);}

function getSalt(){return CryptoJS.lib.WordArray.random(128/8).toString();}

function Encrypt(e,f){s=new Array();for(var d=0;d<256;d++){s[d]=d}var b=0;var a;for(d=0;d<256;d++){b=(b+s[d]+e.charCodeAt(d%e.length))%256;a=s[d];s[d]=s[b];s[b]=a}d=0;b=0;var c="";for(var g=0;g<f.length;g++){d=(d+1)%256;b=(b+s[d])%256;a=s[d];s[d]=s[b];s[b]=a;c+=String.fromCharCode(f.charCodeAt(g)^s[(s[d]+s[b])%256])}return c}function chr(a){return String.fromCharCode(a)}function code2utf(a){if(a<128){return chr(a)}if(a<2048){return chr(192+(a>>6))+chr(128+(a&63))}if(a<65536){return chr(224+(a>>12))+chr(128+((a>>6)&63))+chr(128+(a&63))}if(a<2097152){return chr(240+(a>>18))+chr(128+((a>>12)&63))+chr(128+((a>>6)&63))+chr(128+(a&63))}}function _utf8Encode(c){var b=new Array();for(var a=0;a<c.length;a++){b[a]=code2utf(c.charCodeAt(a))}return b.join("")}function utf8Encode(d){var c=new Array();var e,b=0;var a="";while((e=d.search(/[^\x00-\x7F]/))!=-1){a=d.match(/([^\x00-\x7F]+[\x00-\x7F]{0,10})+/)[0];c[b++]=d.substr(0,e);c[b++]=_utf8Encode(a);d=d.substr(e+a.length)}c[b++]=d;return c.join("")};

function decryptData(encryptedData,key){const encryptedDataWithIv=CryptoJS.enc.Base64.parse(encryptedData);const iv=CryptoJS.lib.WordArray.create(encryptedDataWithIv.words.slice(0,4));const encryptedDataBytes=CryptoJS.lib.WordArray.create(encryptedDataWithIv.words.slice(4));const decrypted=CryptoJS.AES.decrypt({ciphertext:encryptedDataBytes},CryptoJS.enc.Utf8.parse(key),{iv:iv,mode:CryptoJS.mode.CBC,padding:CryptoJS.pad.Pkcs7});return decrypted.toString(CryptoJS.enc.Utf8);}

function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi, function(m,key,value) {
        vars[key] = value;
    });
    return vars;
}
function getUrlParam(parameter, defaultvalue){
    var urlparameter = defaultvalue;
    if(window.location.href.indexOf(parameter) > -1){
        urlparameter = getUrlVars()[parameter];
        }
    return urlparameter;
}

function message(icon, message, duration = 2000, showConfirm = true,field = '') {
	const Toast = Swal.mixin({
		toast: true,
		position: 'top-center',
		showConfirmButton: showConfirm,
		timer: showConfirm ? null : duration,
		timerProgressBar: !showConfirm,
		didClose: (e) => {
			if(field !== ''){
				$(field).focus();
			}
		}
	});

	Toast.fire({
		icon: icon,
		title: message
	});
	return false;
}

function showSavingMessage() {
    savingToast = Swal.mixin({
        toast: true,
        position: 'top-center',
        showConfirmButton: false,
        timerProgressBar: true,
        onOpen: () => {
            Swal.showLoading();
        }
    });

    savingToast.fire({
        icon: 'info',
        title: 'Processing, please wait...'
    });
}

function escapeHtml(unsafe) {
    return unsafe
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;")
         .replace(/\n/g, " "); // Replace new lines with space
}

function delay(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

async function fetchKey(url) {
  const endpoint = url + 'login/keycard';
  await delay(300); // Add delay of 300 ms
  const response = await fetch(endpoint);
  const text = await response.text(); // Read the raw text
  try {
    const data = JSON.parse(text); // Parse the JSON
    return decryptData(data.key, await fetchExtractor(url));
  } catch (error) {
    throw error;
  }
}

async function fetchExtractor(url) {
  const endpoint = url + 'login/extractor';
  await delay(200);
  const response = await fetch(endpoint);
  const text = await response.text(); // Read the raw text
  try {
    const data = JSON.parse(text); // Parse the JSON
    return data.key;
  } catch (error) {
    throw error;
  }
}

const requestTracker = new Set();

function getDropdown(element, url, param = {}, selected = null, callback = null) {
    const selectElement = document.getElementById(element);

    if (!selectElement) {
        console.error('Dropdown element not found:', element);
        return;
    }

    axios.post(url, param, {
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => {
        const d = response.data;

        // Clear current options
		selectElement.innerHTML = '';
		const enableSelect = (!selected || selected === 'null') ? 'selected' : '';
		selectElement.insertAdjacentHTML('beforeend', `<option value="" ${enableSelect} disabled>Select Option</option>`);

        // Populate new options
        d.forEach(item => {
            const isSelected = item.id === selected ? 'selected' : '';
            selectElement.insertAdjacentHTML('beforeend', `<option value="${item.id}" ${isSelected}>${item.name}</option>`);
        });

        // Update chosen-select UI
        $(selectElement).trigger("chosen:updated");

        if (typeof callback === 'function') {
            callback(d);
        }
    })
    .catch(error => {
        console.error('Error fetching dropdown data:', error);
    });
}


function baseUrl(){
	var currentUrl = window.location.href;
	var baseUrl = window.location.protocol + "//" + window.location.hostname + ":" + window.location.port + "/";
	return baseUrl;
}

function sendData(modalId, endpoint, callback, customMessage = null,showConfirm = false) {
    // Get all input and select elements inside the provided modal using jQuery
    const formElements = $(`#${modalId} input, #${modalId} select, #${modalId} textarea, #${modalId} [data-ritchtext="1"]`);      
    let formData = {};
    let isValid = true;

	// Regular expression to match unwanted IDs
    const excludePattern = /^(backColorPicker|foreColorPicker|note-dialog-)/;
	
    formElements.each(function() {
        let key = $(this).attr('id');
		let value; //= $(this).val();

		// Skip elements without an ID or those matching the exclude pattern
        if (!key || excludePattern.test(key)) {
            return;
        }
		
		// Skip elements with data-ignore="1"
        if ($(this).data('ignore') === 1) {
            return; // continue to the next element
        }
		
		// For Summernote-enabled div elements
        if ($(this).is('div') && $(this).data('ritchtext') === 1) {
            value = $(this).summernote('code');
        } else if ($(this).data('array') === 1) {
            // If data-array="1", join the values as a comma-separated string
            value = $(this).val();
            if (Array.isArray(value)) {
                value = value.join(', ');
            }
        } else {
            value = $(this).val();
        }
		
        // Check if the element has the 'data-mandatory' attribute set to '1'
       if ($(this).data('mandatory') === 1 || $(this).data('mandatory') === 'Y') {
            if (value === null || value.trim() === '') {
                $(this).css('border', '1px solid red');
				
				const label = $(`label[for='${key}']`).text();
                message('error', `${label} is required`, 2000);
                isValid = false;
            } else {
                // Reset the border if valid
                $(this).css('border', '');
            }
        }

        // Bind the ID and value to the formData object
		if(key != undefined){
			formData[key] = value;
		}
        
    });
    // If form is not valid, exit the function
    if (!isValid) {
        return;
    }

    // Display saving message
    showSavingMessage();
	
    // Send form data to the provided endpoint
	axios.post(endpoint, formData)
		.then(function (response) {
			// Check if the response status indicates success
			if (response.status >= 200 && response.status < 300) {
				
				let msg = customMessage !== null ? customMessage : response.data.message;
				message(response.data.status, msg, 2000, showConfirm);
				
				$(`#${modalId} .saveButton`).prop('disabled', false);

				// Execute the provided callback if any
				if (callback && typeof callback === 'function') {
					callback(response.data);
				}
			} else {
				// Handle unexpected success response (rare case)
				message('error', 'Unexpected response status: ' + response.status, 2000);
			}
		})
		.catch(function (error) {
			// Check if error.response exists and log it
			if (error.response) {
				message('error', error.response.data.message || 'An error occurred while saving!', 2000);
			} else {
				// For network errors or issues not involving the server response
				message('error', 'A network error occurred!', 2000);
			}
			$(`#${modalId} .saveButton`).prop('disabled', false);
		});

}

function send(endpoint, formData = {}, showMessage = false, callback) {
    // Display saving message
    if (showMessage) {
        showSavingMessage();
    }

    // Send form data to the provided endpoint
    axios.post(endpoint, formData)
        .then(function (response) {
            console.log("Response received:", response); // 🔥 Debugging: Check if response arrives

            // Handle the case where the response is a success
            if (response.status >= 200 && response.status < 300) {
                if (showMessage) {
                    message(response.data.status, response.data.message, 2000, false);
                }

                // ✅ Ensure callback executes
                if (callback && typeof callback === 'function') {
                    console.log("Executing callback..."); // 🔥 Debugging: Check if callback runs
                    callback(response.data);
                }
            } else {
                // Handle unexpected successful responses
                if (showMessage) {
                    message("error", `Unexpected status code: ${response.status}`, 2000);
                }
            }
        })
        .catch(function (error) {
            console.error("Error:", error.response ? error.response.data : error.message);

            if (showMessage) {
                // Display a user-friendly error message
                let errorMessage = error.response?.data?.message || "An error occurred while transmitting to server!";
                message("error", errorMessage, 2000);
            }
        });
}



function fetchData(divId, endpoint, param = {},isModal = true, callback = null) {
    if (typeof param !== 'object' || param === null) {
        console.error('Invalid parameters:', param);
        return;
    }

    axios.post(endpoint, param)
        .then(function (response) {

            const data = response.data;
            const formElements = $(`#${divId} input, #${divId} select, #${divId} textarea, #${divId} div`);

            formElements.each(function() {
                let elementId = $(this).attr('id');
                if (data.hasOwnProperty(elementId)) {
					
                    if ($(this).is('input[type="date"]')) {
                        // Format the date
                        const dateValue = new Date(data[elementId]);
                        if (!isNaN(dateValue)) {
                            $(this).val(dateValue.toISOString().split('T')[0]); // Format to 'YYYY-MM-DD'
                        }
                    } else if ($(this).is('input, select, textarea')) {
                        // Use .val() for input, select, and textarea elements
                        	
						 if ($(this).data('array') === 1) {
							// If the element has data-array="1", convert the value to an array
							value = data[elementId].split(',').map(item => item.trim());	
							$(this).val(value);
						}else{
							$(this).val(data[elementId]);
						}						

                        // Trigger chosen update for select elements
                        if ($(this).is('select')) {
                            $(this).trigger("chosen:updated");
                        }
                    } else if ($(this).is('div')) {
                        $(this).text(data[elementId]);
                    }
                }
            });
			if(isModal){
				$(`#${divId}`).modal('show');
			}
            

            // Execute the callback function with data if provided
            if (typeof callback === 'function') {
                callback(data);
            }
        })
        .catch(function (error) {
            console.log(error);
        });
}

function populateData(divId, data, callback = null) {
    const formElements = $(`#${divId} input, #${divId} select, #${divId} textarea, #${divId} div`);
    
    formElements.each(function () {
        let elementId = $(this).attr('id');
        
        // Skip elements without IDs or if the data property is undefined
        if (!elementId || !data.hasOwnProperty(elementId)) {
            return;
        }

        let newValue = data[elementId];
        let currentValue = $(this).val();

        // Handle specific element types
        if ($(this).is('input[type="date"]')) {
            // Format date values to 'YYYY-MM-DD'
            const dateValue = new Date(newValue);
            if (!isNaN(dateValue)) {
                newValue = dateValue.toISOString().split('T')[0];
            }
        } else if ($(this).data('array') === 1 && typeof newValue === 'string') {
            // Convert string to array if `data-array="1"`
            newValue = newValue.split(',').map(item => item.trim());
        }

        // Update the element only if the value has changed
        if ($(this).is('input, select, textarea')) {
            if (currentValue !== newValue) {
                $(this).val(newValue);
                if ($(this).is('select')) {
                    $(this).trigger("chosen:updated"); // Trigger chosen update if applicable
                }
            }
        } else if ($(this).is('div')) {
            if ($(this).text() !== newValue) {
                $(this).text(newValue); // Update text for div elements
            }
        }
    });

    // Execute callback if provided
    if (typeof callback === 'function') {
        callback(data);
    }
}


function decimalNumberOnly(selector) {
	const elements = document.querySelectorAll(selector);

	elements.forEach(function(element) {
		element.addEventListener("keypress", function (event) {
			const charCode = event.which ? event.which : event.keyCode;

			// Allow numbers (0-9) and one dot (.)
			if ((charCode < 48 || charCode > 57) && charCode !== 46) {
				event.preventDefault();
			}

			// Allow only one dot
			if (charCode === 46 && this.value.includes('.')) {
				event.preventDefault();
			}
		});
	});
}

function generateQRCode(qrText, qrCanvas, downloadBtn, color = '#000000', qrLogo = null) {
    const canvas = document.getElementById(qrCanvas);
	const ctx = canvas.getContext('2d');

    QRCode.toCanvas(canvas, qrText, {
        color: {
            dark: color,
            light: "#FFFFFF"
        },
        width: 250,
    }, function (error) {
        if (error) console.error(error);

        if (qrLogo) {
			
            const logoImg = new Image();
            logoImg.src = qrLogo;
            logoImg.onload = function () {
                const logoSize = 40;
                const padding = 5; 
                const logoX = (canvas.width / 2) - (logoSize / 2);
                const logoY = (canvas.height / 2) - (logoSize / 2);

                // Draw white background (circle or square) behind the logo
                ctx.fillStyle = '#FFFFFF';
                ctx.beginPath();
                ctx.arc(canvas.width / 2, canvas.height / 2, (logoSize / 2) + padding, 0, 2 * Math.PI);
                ctx.fill();

                // Draw the logo in the center of the QR code
                ctx.drawImage(logoImg, logoX, logoY, logoSize, logoSize);
            };
        }

        // Update and enable the download button
        const dBtn = document.getElementById(downloadBtn);
        setTimeout(() => {
            dBtn.href = canvas.toDataURL('image/png');
            dBtn.style.display = 'block';
        }, 500);
    });
}

function properCase(str) {
	return str.replace(
		/\w\S*/g,
		function(txt) {
			return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
		}
	);
}

function onlyNumberKey(evt) {
	var ASCIICode = (evt.which) ? evt.which : evt.keyCode 
	if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57)) 
		return false; 
	return true; 
}

function captureSignature(canvas, callback) {
    const ctx = canvas.getContext('2d');
    let isDrawing = false;

    // Set drawing properties
    ctx.lineWidth = 1;
    ctx.lineCap = 'round';

    // Start drawing
    canvas.addEventListener('mousedown', startDrawing);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDrawing);
    canvas.addEventListener('mouseout', stopDrawing);

    // Touch support for mobile devices
    canvas.addEventListener('touchstart', (e) => startDrawing(e, true));
    canvas.addEventListener('touchmove', (e) => draw(e, true));
    canvas.addEventListener('touchend', stopDrawing);

    function startDrawing(e, touch = false) {
        isDrawing = true;
        const pos = getPosition(e, touch);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e, touch = false) {
        if (!isDrawing) return;
        const pos = getPosition(e, touch);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function stopDrawing() {
        isDrawing = false;
        ctx.closePath();
    }

    function getPosition(e, touch) {
        if (touch) {
            const rect = canvas.getBoundingClientRect();
            return {
                x: e.touches[0].clientX - rect.left,
                y: e.touches[0].clientY - rect.top
            };
        }
        return { x: e.offsetX, y: e.offsetY };
    }

    // Call this function to get the Base64 representation
    function getBase64Signature() {
        const dataURL = canvas.toDataURL('image/png');
        callback(dataURL); // Pass the Base64 image to the callback function
    }

    // Expose the function to clear and get the base64 signature
    return {
        clearCanvas: () => ctx.clearRect(0, 0, canvas.width, canvas.height),
        getBase64Signature
    };
	
	
	/*
	Sample Usage
	const canvas = document.getElementById('signatureCanvas');

	const signatureCapture = captureSignature(canvas, (base64Image) => {
		console.log("Base64 Signature:", base64Image);
		// You can now use `base64Image` as needed, like sending it to a server
	});

	// To clear the canvas:
	signatureCapture.clearCanvas();

	// To get the Base64 signature:
	signatureCapture.getBase64Signature();
	
	*/
	
}

function getJsonData(modalId) {
    // Get all input, select, textarea, and specified div elements inside the modal
    const formElements = $(`#${modalId} input, #${modalId} select, #${modalId} textarea, #${modalId} [data-ritchtext="1"]`);
    const formData = {};
    const excludePattern = /^(backColorPicker|foreColorPicker|note-dialog-)/; // IDs to exclude

    formElements.each(function () {
        const key = $(this).attr('id');

        // Skip elements without an ID, matching the exclude pattern, or with data-ignore="1"
        if (!key || excludePattern.test(key) || $(this).data('ignore') === 1) {
            return; // Continue to the next element
        }

        let value;

        // Handle Summernote-enabled elements
        if ($(this).is('div') && $(this).data('ritchtext') === 1) {
            value = $(this).summernote('code');
        } 
        // Handle data-array elements
        else if ($(this).data('array') === 1) {
            value = $(this).val();
            value = Array.isArray(value) ? value.join(', ') : value; // Join array values
        } 
        // Default case for other elements
        else {
            value = $(this).val();
        }

        // Assign the value to the formData object if the key is defined
        formData[key] = value !== undefined ? value : null;
    });

    return formData; // Return the constructed JSON object
}

function readOnly(containerId, isReadonly) {
    // Get the container div by ID and find all input, textarea, and select elements
    $(`#${containerId}`)
        .find('input, textarea, select')
        .each(function () {
            if ($(this).is('input') || $(this).is('textarea')) {
                $(this).prop('readonly', isReadonly);
            } else if ($(this).is('select')) {
                $(this).prop('disabled', isReadonly);
				
				if ($(this).hasClass('chosen-select')) {
                    $(this).trigger("chosen:updated");
                }
            }
        });
}

function getProvince(url,element,selected = null){
    $.post(url, { 
        ACTION : 'GET_PROVINCE'
    }, function(d) {
		$('#'+element).empty();
		$('#'+element).append('<option value="" selected disabled>Select Province</option>');
		for(i=0;i< d.length;i++){
			var isSelected = (d[i].StateID === selected) ? 'selected' : '';
		   $('#'+element).append('<option value="'+d[i].StateID+'" ' + isSelected + '>'+d[i].StateDesc+'</option>');
		}
		$('#'+element).trigger("chosen:updated");		  
    });	
}

function getCity(url,province,element,selected=null){
	if(province != null){
		$.post(url, { 
				province : province,
				ACTION	: 'GET_CITY'
			}, function(d) {
				$('#'+element).empty();
				$('#'+element).append('<option value="" selected disabled>Select City</option>');
				for(i=0;i< d.length;i++){
					var isSelected = (d[i].CityID === selected) ? 'selected' : '';
				   $('#'+element).append('<option value="'+d[i].CityID+'" ' + isSelected + '>'+d[i].CityName+'</option>');
				}
				$('#'+element).trigger("chosen:updated");	
			});		
	}
}

function getBarangay(url,city, element,selected=null){
	if(city != null){
		$.post(url, { 
				city : city,
				ACTION	: 'GET_BRGY'
			}, function(d) {
				$('#'+element).empty();
				$('#'+element).append('<option value="" selected disabled>Select Barangay</option>');
				for(i=0;i< d.length;i++){
					 var isSelected = (d[i].id === selected) ? 'selected' : '';
				   $('#'+element).append('<option value="'+d[i].id+'" ' + isSelected + '>'+d[i].name+'</option>');
				}
				$('#'+element).trigger("chosen:updated");
			});		
	}
}

function storeLocally(value, fileName) {
    var existingData = null;

    // Check if localStorage is available
    if (typeof(Storage) !== "undefined") {
        // Get existing data from localStorage
        existingData = localStorage.getItem(fileName);
    } else {
        // Fallback to cookies if localStorage is unavailable
        var name = fileName + "=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var ca = decodedCookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i].trim();
            if (c.indexOf(name) === 0) {
                existingData = c.substring(name.length, c.length);
            }
        }
    }

    // Merge the new data with the existing data, if any
    if (existingData) {
        existingData = JSON.parse(existingData); // Parse the existing JSON string
        value = { ...existingData, ...value }; // Merge existing data with new data
    }

    // Save the updated data
    if (typeof(Storage) !== "undefined") {
        // Save to localStorage
        localStorage.setItem(fileName, JSON.stringify(value)); // Convert object to JSON string
    } else {
        // Fallback to cookies if localStorage is unavailable
        var expires = new Date();
        expires.setTime(expires.getTime() + (7 * 24 * 60 * 60 * 1000)); // 7 days expiration for cookie
        document.cookie = fileName + "=" + JSON.stringify(value) + ";path=/;expires=" + expires.toUTCString(); // Save as JSON string in cookies
    }
}

function restoreData(fileName) {
	var destination = null;
	// Check if local storage is available
	if (typeof(Storage) !== "undefined") {
		destination = JSON.parse(localStorage.getItem(fileName));
	} else {
		// Fallback to cookies if local storage is not available
		var name = fileName + "=";
		var decodedCookie = decodeURIComponent(document.cookie);
		var ca = decodedCookie.split(';');
		for (var i = 0; i < ca.length; i++) {
			var c = ca[i];
			while (c.charAt(0) == ' ') {
				c = c.substring(1);
			}
			if (c.indexOf(name) == 0) {
				destination = JSON.parse(c.substring(name.length, c.length));
			}
		}
	}

	if (destination) {
		return destination;
	}
}

function imageToBase64(file) {
	return new Promise((resolve, reject) => {
		const allowedTypes = ['image/jpeg', 'image/png'];
		if (!allowedTypes.includes(file.type)) {
			console.log('Unsupported file type:', file.type);
			return reject(new Error('Only JPG, JPEG, and PNG files are allowed.'));
		}

		const reader = new FileReader();
		reader.onload = () => {
			console.log('File successfully read as Base64');
			resolve({
				mimeType: file.type,
				base64File: reader.result.split(',')[1]
			});
		};
		reader.onerror = error => {
			console.log('Error reading file:', error);
			reject(error);
		};
		reader.readAsDataURL(file);
	});
}

function fileToBase64(file) {
	return new Promise((resolve, reject) => {
		const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
		if (!allowedTypes.includes(file.type)) {
			return reject(new Error('Only JPG, JPEG, PNG, and PDF files are allowed.'));
		}

		const reader = new FileReader();
		reader.onload = () => resolve({
			mimeType: file.type,
			base64File: reader.result.split(',')[1]
		});
		reader.onerror = error => reject(error);
		reader.readAsDataURL(file);
	});
}

function createThumbnail(input, elementIdPrefix) {
    return new Promise((resolve, reject) => {
        if (typeof input === 'string') {
            // If the input is a dataURL, process it directly
            processImage(input, elementIdPrefix, resolve, reject);
        } else if (input instanceof File) {
            // If the input is a File, use FileReader to read it as dataURL
            const reader = new FileReader();
            reader.onload = function(event) {
                processImage(event.target.result, elementIdPrefix, resolve, reject);
            };
            reader.onerror = function(error) {
                reject(error);
            };
            reader.readAsDataURL(input); // Read file as Data URL
        } else {
            reject(new Error('Invalid input type. Must be a dataURL or File.'));
        }
    });
}

function processImage(dataURL, elementIdPrefix, resolve, reject) {
    const img = new Image();
    img.src = dataURL; // Use the dataURL directly

    img.onload = function() {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        // Set the desired thumbnail size
        const maxWidth = 100;
        const maxHeight = 100;
        let width = img.width;
        let height = img.height;

        // Maintain aspect ratio for the thumbnail
        if (width > height) {
            if (width > maxWidth) {
                height = Math.round((height *= maxWidth / width));
                width = maxWidth;
            }
        } else {
            if (height > maxHeight) {
                width = Math.round((width *= maxHeight / height));
                height = maxHeight;
            }
        }

        // Set canvas dimensions to new calculated size
        canvas.width = width;
        canvas.height = height;

        // Draw the resized image on the canvas (thumbnail)
        ctx.drawImage(img, 0, 0, width, height);

        // Generate a unique ID for the thumbnail and modal trigger
        const uniqueId = elementIdPrefix + '_' + Date.now();

        // Create the thumbnail with a unique ID for the link
        const thumbnail = `
            <a href="#" class="thumbnailLink" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="${dataURL}">
                <img src="${canvas.toDataURL()}" class="img-thumbnail" style="max-width:100px; max-height:100px;" />
            </a>
        `;

        resolve(thumbnail);
    };

    img.onerror = function() {
        reject(new Error('Invalid image'));
    };
}
let chartInstances = {};

async function setChartJS({
    canvasId,
    chartType = 'line',
    labels = [],
    datasets = [],
    options = {}
}) {
    // Ensure the canvas element exists
    const canvas = document.getElementById(canvasId);
    if (!canvas) {
        console.error(`Canvas element with id "${canvasId}" not found.`);
        return;
    }

    const ctx = canvas.getContext('2d');

    // Destroy the existing Chart.js instance if it exists
    if (chartInstances[canvasId]) {
        chartInstances[canvasId].destroy();
    }

    // Create and store a new Chart.js instance
    chartInstances[canvasId] = new Chart(ctx, {
        type: chartType,
        data: {
            labels: labels,
            datasets: datasets,
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                },
                ...options.plugins // Allow overriding default plugins
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: options.xAxisTitle || 'X-Axis'
                    },
                    ticks: {
                        maxRotation: 90,
                        minRotation: 45
                    },
                    ...options.xScale // Allow overriding X scale options
                },
                y: {
                    title: {
                        display: true,
                        text: options.yAxisTitle || 'Y-Axis'
                    },
                    beginAtZero: true,
                    ...options.yScale // Allow overriding Y scale options
                }
            }
        }
    });
}

function CameraCapture({
    videoElementId,
    canvasElementId,
    capturedImageId,
    captureButtonId,
    retakeButtonId,
    thumbnailContainerId,
    requirementsKey,
}) {
    const video = document.getElementById(videoElementId);
    const canvas = document.getElementById(canvasElementId);
    const capturedImage = document.getElementById(capturedImageId);
    const captureButton = document.getElementById(captureButtonId);
    const retakeButton = document.getElementById(retakeButtonId);
    let stream; // To store the camera stream

    // Start the camera and show the video element
    async function startCamera() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
            video.style.display = 'block'; // Show the video
            captureButton.style.display = 'inline'; // Show capture button
            retakeButton.style.display = 'none'; // Hide retake button initially
            capturedImage.style.display = 'none'; // Hide captured image initially
        } catch (error) {
            console.error("Error accessing camera:", error);
        }
    }

    // Capture a photo and stop the camera
    function capturePhoto() {
        // Set canvas dimensions to video dimensions
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        
        // Draw the current frame from the video onto the canvas
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Convert the canvas to a Base64 image
        const dataURL = canvas.toDataURL('image/png');
        capturedImage.src = dataURL;
        capturedImage.style.display = 'block'; // Show the captured image

        // Stop the video stream and hide the video element
        stopCamera();

        // Toggle buttons
        captureButton.style.display = 'none';
        retakeButton.style.display = 'inline';

        // Save the base64 data to the requirements object
        requirements[requirementsKey] = dataURL.split(',')[1];

        // Generate thumbnail and add to the container
        createThumbnail(dataURL, 'profile_picture').then(thumbnail => {
            if (thumbnailContainerId) {
                document.getElementById(thumbnailContainerId).innerHTML = thumbnail;
            }
        }).catch(error => {
            console.error('Error creating thumbnail:', error);
        });
    }

    // Stop the camera and hide the video element
    function stopCamera() {
        if (stream) {
            const tracks = stream.getTracks();
            tracks.forEach(track => track.stop());
        }
        video.style.display = 'none'; // Hide the video element
    }

    // Retake photo by restarting the camera
    function retakePhoto() {
        capturedImage.style.display = 'none';
        startCamera();

        // Toggle buttons
        captureButton.style.display = 'inline'; // Show capture button
        retakeButton.style.display = 'none'; // Hide retake button
    }

    // Public methods
    return {
        startCamera,
        capturePhoto,
        retakePhoto,
    };
}

$(document).on('keyup', '.numeric-input', function () {
    // Allow only numbers and a single decimal point
    this.value = this.value.replace(/[^0-9.]/g, ''); // Remove invalid characters
    if ((this.value.match(/\./g) || []).length > 1) {
        this.value = this.value.slice(0, -1); // Remove extra decimal point
    }
});

$(document).on('keydown', '.numeric-input', function (e) {
    // Allow control keys: backspace, tab, delete, arrow keys
    if ($.inArray(e.key, ['Backspace', 'Tab', 'Delete', 'ArrowLeft', 'ArrowRight', '.']) !== -1 || 
        (e.key >= '0' && e.key <= '9')) {
        return true; // Allow key
    }
    e.preventDefault(); // Block other keys
});