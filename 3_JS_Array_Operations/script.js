function generateDynamicInputBoxes()
{
  var size = document.getElementById("arrInput").value;
  var container = document.getElementById("arrayContainer");
  container.innerHTML = "";

  for(let i = 0; i < size; i++)
  {
    let input = document.createElement("input");
    input.type = "number";
    input.id = "arrInput" + (i+1);
    input.className = "form-control my-2";
    input.placeholder = "Element " + (i+1);

    container.appendChild(input);
  }
}

function getArray()
{
  let size = document.getElementById("arrInput").value;
    let arr = [];

    for(let i = 0; i < size; i++)
    {
        let value = document.getElementById("arrInput" + (i+1)).value;
        arr.push(Number(value));
    }

    return arr;
}

function showOriginalArray()
{
    let arr = getArray();
    document.getElementById("originalArray").value = arr.join(", ");
}

function reverseArray()
{
  let arr = getArray();
  
  let start = 0;
  let end = arr.length - 1;
  while(start < end)
  {
    let temp = arr[start];
    arr[start] = arr[end];
    arr[end] = temp;
    start++;
    end--;
  }
  document.getElementById("reverseArrayOutput").value = arr.join(", ");
}

function bubbleSort()
{
    let arr = getArray();
    let n = arr.length;

    for(let i = 0; i < n-1; i++)
    {
        for(let j = 0; j < n-i-1; j++)
        {
            if(arr[j] > arr[j+1])
            {
                let temp = arr[j];
                arr[j] = arr[j+1];
                arr[j+1] = temp;
            }
        }
    }

    document.getElementById("sortedArrayOutput").value = arr.join(", ");
}


function merge(left, right)
{
    let result = [];
    let i = 0;
    let j = 0;

    while(i < left.length && j < right.length)
    {
        if(left[i] < right[j])
        {
            result.push(left[i]);
            i++;
        }
        else
        {
            result.push(right[j]);
            j++;
        }
    }

    while(i < left.length)
    {
        result.push(left[i]);
        i++;
    }

    while(j < right.length)
    {
        result.push(right[j]);
        j++;
    }

    return result;
}

function mergeSort(arr)
{
    if(arr.length <= 1)
        return arr;

    let mid = Math.floor(arr.length / 2);

    let left = arr.slice(0, mid);
    let right = arr.slice(mid);

    return merge(mergeSort(left), mergeSort(right));
}

function mergeSortCall()
{
    let arr = getArray();

    let sorted = mergeSort(arr);

    document.getElementById("sortedArrayOutput").value = sorted.join(", ");
}

function linearSearch()
{
    let arr = getArray();
    let key = Number(document.getElementById("searchKey").value);

    let position = -1;

    for(let i = 0; i < arr.length; i++)
    {
        if(arr[i] === key)
        {
            position = i;
            break;
        }
    }

    if(position !== -1)
        document.getElementById("searchResult").value = "Element found at index " + position;
    else
        document.getElementById("searchResult").value = "Element not found";
}



function binarySearch()
{
    let arr = getArray();
    let key = Number(document.getElementById("searchKey").value);

    let n = arr.length;

    // Sort array first (Bubble sort logic)
    for(let i = 0; i < n-1; i++)
    {
        for(let j = 0; j < n-i-1; j++)
        {
            if(arr[j] > arr[j+1])
            {
                let temp = arr[j];
                arr[j] = arr[j+1];
                arr[j+1] = temp;
            }
        }
    }

    let low = 0;
    let high = n - 1;
    let position = -1;

    while(low <= high)
    {
        let mid = Math.floor((low + high) / 2);

        if(arr[mid] === key)
        {
            position = mid;
            break;
        }
        else if(key < arr[mid])
        {
            high = mid - 1;
        }
        else
        {
            low = mid + 1;
        }
    }

    if(position !== -1)
        document.getElementById("searchResult").value = "Element found at index " + position + " (in sorted array)";
    else
        document.getElementById("searchResult").value = "Element not found";
}