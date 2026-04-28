const rules={
    name: {
        regex:/^[A-Za-zÀ-ỹ\s]{2,50}$/,
        msg: "Tên phải từ 2-50 ký tự và không chứa ký tự đặt biệt."
    },
    birth: {
        regex: /.+/,
        msg: "Vui lòng nhập ngày sinh."
    },
    chuyenKhoa: {
        regex: /.+/,
        msg: "Vui lòng chọn chuyên khoa."
    },
    phone: {
        regex: /^0[1-9][0-9]{8}$/,
        msg: "Số điện thoại phải bắt đầu bằng số 0 và gồm 10 chữ số."
    },
    address: {
        regex: /^.{2,100}$/,
        msg: "Vui lòng nhập địa chỉ từ 2-100 kí tự."
    },
    email: {
        regex: /^[a-zA-Z0-9._+-]+@gmail\.com$/i,
        msg: "Nhập đúng định dạng email email@gmail.com"
    },
    nameDV: {
        regex: /^[a-zA-ZÀ-ỹ0-9\s-]{2,100}$/,
        msg: "Nhập tên dịch vụ."
    },
    giaDV: {
        regex: /^[0-9]+$/,
        msg: "Giá dịch vụ phải là số dương."
    },
    tenVT: { 
        regex: /^[a-zA-ZÀ-ỹ\s]{2,20}$/, 
        msg: "Tên vai trò từ 2-20 ký tự." 
    },
    chuanDoan: {
        regex: /^.{2,500}$/,
        msg: "Vui lòng nhập chuẩn đoán bệnh (tối thiểu 2 ký tự)."
    },
    phuongPhap: {
        regex: /^.{2,500}$/,
        msg: "Vui lòng nhập phương pháp điều trị."
    },
    gioiThieu: {
        regex: /^.{2,500}$/,
        msg: "Vui lòng nhập giới thiệu."
    }
};
function xacThuc(input){
    const type=input.getAttribute('data-type');
    const rule=rules[type];
    const group=input.closest('.form-group');

    if(!rule || !group) return true;
    const errSpan=group.querySelector('.text-danger');
    const value=input.value.trim();
    const isValid=rule.regex.test(value);

    if(!isValid){
        input.classList.add('is-invalid');// viền đỏ boostrap
        input.classList.remove('is-valid');// xóa viền xanh
        if(errSpan) errSpan.innerText=rule.msg;
        return false;
    }
    else{
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        if(errSpan) errSpan.innerText="";
        return true;
    }
}
document.addEventListener('DOMContentLoaded',function(){
    const forms=document.querySelectorAll('.form-val');
    forms.forEach(form => {
        const inputs=form.querySelectorAll('.val');
        inputs.forEach(input=>{
            input.addEventListener('input',()=>xacThuc(input));
            input.addEventListener('blur',()=>xacThuc(input));
        });
        //kiem tra khi nhan submit
        form.addEventListener('submit',function(e){
            let formValid=true;
            inputs.forEach(input=>{
                if(!xacThuc(input)){
                    formValid=false;
                }
            });
            if(!formValid){
                e.preventDefault();
                alert('Kiểm tra lại các thông tin!');
                form.querySelector('.is-invalid').focus();
            }
        });
    });
});