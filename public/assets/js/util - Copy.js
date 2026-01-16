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

function message(icon,message,duration){
	 const Toast = Swal.mixin({
		toast: true,
		position: 'top-center',
		showConfirmButton: false,
		timer: duration,
		timerProgressBar: true
	})

	Toast.fire({
		icon: icon,
		title: message
	})
	return false;		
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

function getDropdown(element, url, param = {}, selected = null) {
  // Ensure param is an object
  if (typeof param !== 'object' || param === null) {
    console.error('Invalid parameters:', param);
    return;
  }

  axios.post(url, param, {
    headers: {
      'Content-Type': 'application/json',
    }
  })
  .then(response => {
    const d = response.data;
    const selectElement = document.getElementById(element);
    if (!selectElement) {
      console.error('Element not found:', element);
      return;
    }
    
    // Clear current options
    selectElement.innerHTML = '';
    selectElement.insertAdjacentHTML('beforeend', '<option value="" selected disabled>Select Option</option>');
    
    // Populate options
    for (let i = 0; i < d.length; i++) {
      const isSelected = (d[i].id === selected) ? 'selected' : '';
      selectElement.insertAdjacentHTML('beforeend', `<option value="${d[i].id}" ${isSelected}>${d[i].name}</option>`);
    }
    
    // Trigger update on chosen-selct
    $(selectElement).trigger("chosen:updated");
  })
  .catch(error => console.error('Axios error:', error));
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
        title: 'Saving, please wait...'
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

function getProvince(endpoint, element, selected = null) {
    axios.post(endpoint, {})
        .then(function(response) {
            let provinces = response.data;

            // Build options HTML
            let options = provinces.map(province => {
                const isSelected = province.code === selected ? 'selected' : '';
                return `<option value="${province.code}" ${isSelected}>${province.name}</option>`;
            });

            // Prepend the default option and set the HTML in one go
            $('#' + element)
                .empty()
                .append(`<option value="" selected disabled>Select Province</option>`)
                .append(options.join(''));

            // Trigger chosen update if needed
            $('#' + element).trigger("chosen:updated");
        })
        .catch(function(error) {
            console.error('Error fetching provinces:', error);
        });
}


function getCity(endpoint, element, province, selected = null) {
    if (province) {
        axios.post(endpoint, { province: province })
            .then(function(response) {
                let cities = response.data;
                let options = cities.map(city => {
                    const isSelected = city.code === selected ? 'selected' : '';
                    return `<option value="${city.code}" ${isSelected}>${city.name}</option>`;
                });

                $('#' + element)
                    .empty()
                    .append('<option value="" selected disabled>Select City</option>')
                    .append(options.join(''));

                $('#' + element).trigger("chosen:updated");
            })
            .catch(function(error) {
                console.error('Error fetching cities:', error);
            });
    }
}

function getBarangay(endpoint, element, city, selected = null) {
    if (city) {
        axios.post(endpoint, { city: city })
            .then(function(response) {
                let barangays = response.data;
                let options = barangays.map(barangay => {
                    const isSelected = barangay.code === selected ? 'selected' : '';
                    return `<option value="${barangay.code}" ${isSelected}>${barangay.name}</option>`;
                });
                $('#' + element)
                    .empty()
                    .append('<option value="" selected disabled>Select Barangay</option>')
                    .append(options.join(''));

                // Trigger update for any select plugin (like chosen) if necessary
                $('#' + element).trigger("chosen:updated");
            })
            .catch(function(error) {
                console.error('Error fetching barangays:', error);
            });
    }
}

function baseUrl(){
	var currentUrl = window.location.href;
	var baseUrl = window.location.protocol + "//" + window.location.hostname + ":" + window.location.port + "/";
	return baseUrl;
}

function sendData(modalId, endpoint, callback) {
    // Get all input and select elements inside the provided modal using jQuery
    const formElements = $(`#${modalId} input, #${modalId} select, #${modalId} textarea`);      
    let formData = {};
    let isValid = true;

    formElements.each(function() {
        let key = $(this).attr('id');
        let value = $(this).val();

		// Skip elements with data-ignore="1"
        if ($(this).data('ignore') === 1) {
            return; // continue to the next element
        }
		
        // Check if the element has the 'data-mandatory' attribute set to '1'
        if ($(this).data('mandatory') === 1) {
            if (value === null || value.trim() === '') {
                $(this).css('border', '1px solid red');
                message('error', `${$(this).prev('label').text()} is required`, 2000);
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
	console.log(formData)
    // If form is not valid, exit the function
    if (!isValid) {
        return;
    }

    // Display saving message
    showSavingMessage();
	
    // Send form data to the provided endpoint
    axios.post(endpoint, formData)
        .then(function (response) {
           message('success', response.data.message, 2000, false);
           $(`#${modalId} .saveButton`).prop('disabled', false);
           
           // Execute the provided callback if any
           if (callback && typeof callback === 'function') {
               callback(response.data);
           }
        })
        .catch(function (error) {
            $(`#${modalId} .saveButton`).prop('disabled', false);
            message('error', 'An error occurred while saving!', 2000);
        });
}

function send(endpoint,formData = {},showMessage = false, callback) {
    // Display saving message
	if(showMessage){
		showSavingMessage();
	}
    // Send form data to the provided endpoint
    axios.post(endpoint, formData)
        .then(function (response) {
			if(showMessage){
				message('success', response.data.message, 2000, false);
			}
           // Execute the provided callback if any
           if (callback && typeof callback === 'function') {
               callback(response.data);
           }
        })
        .catch(function (error) {
			if(showMessage){
				message('error', 'An error occurred while saving!', 2000);
			}

        });
}

function fetchData(divId,endpoint,param={},callback = null){
	if (typeof param !== 'object' || param === null) {
		console.error('Invalid parameters:', param);
		return;
	}	
	axios.post(endpoint, param)
    .then(function (response) {
        const data = response.data;
        const formElements = $(`#${divId} input, #${divId} select, #${divId} textarea`);
        
        formElements.each(function() {
            let elementId = $(this).attr('id');
            if (data.hasOwnProperty(elementId)) {
                // Populate the element with the corresponding value
				$(this).val(data[elementId]);
				
                if ($(this).is('select')) {
                    $(this).trigger("chosen:updated");
                }
            }
        });
        $(`#${divId}`).modal('show');
		
		// Execute the callback function with data if provided
		if (typeof callback === 'function') {
			callback(data);
		}		
    })
    .catch(function (error) {
        console.log(error);
    });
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
			
			const logo = document.getElementById(qrLogo);
            // If a logo is provided, draw it in the center
            const logoImg = new Image();
            logoImg.src = logo.src;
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